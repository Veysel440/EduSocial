<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keşfetmek</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/home/home.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/share/share.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/searchbar/searchbar.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto&display=swap" rel="stylesheet">
    <style>
        /* Arama çubuğu stilini ortalamak */
        .searchbar {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }
        .searchicon {
            margin-right: 10px;
        }
        #searchResults {
            position: absolute;
            top: 80px;
            left: 20px;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 95%;
            display: none;
            max-height: 400px;
            overflow-y: auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        #searchResults.show {
            display: block;
        }
        .result-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #ddd;
            cursor: pointer;
        }
        .result-item:hover {
            background-color: #f1f1f1;
        }
        .result-item img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 15px;
        }
        .result-item p {
            margin: 0;
            font-weight: bold;
            color: #333;
        }

        /* Tweetler ve kullanıcı bilgisi gösterimi */
        .tweets-container {
            display: flex;
            flex-direction: column;
            margin-top: 30px;
        }
        .tweet {
            display: flex;
            align-items: flex-start;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
            background-color: #f9f9f9;
        }
        .tweet img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 15px;
        }
        .tweet .tweet-content {
            flex-grow: 1;
        }
        .tweet .tweet-content p {
            margin: 0;
            font-size: 16px;
            font-weight: normal;
        }

        /* Paylaşım Paneli */
        #sharePanel {
            display: none;
            flex-direction: column;
            background-color: #fff;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1000;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        .profile-container {
            display: flex;
            align-items: center;
        }
        .profile-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 15px;
        }
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
            resize: none;
        }
        .buttons {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }
        .buttons button {
            padding: 10px 20px;
            border-radius: 20px;
            border: none;
            background-color: #1DA1F2;
            color: white;
            cursor: pointer;
        }
        .buttons button:hover {
            background-color: #0d8baf;
        }
    </style>
</head>
<body>
@include('partials.leftverticalmenu')

<div class="rightcontainer">
    <!-- Arama Çubuğu -->
    <section class="searchbar">
        <div class="searchicon"><i class="fa fa-search" aria-hidden="true"></i></div>
        <input type="text" name="search" id="searchbox" placeholder="Search Twitter" autocomplete="off">
        <!-- Arama Sonuçları -->
        <div id="searchResults" class="search-results hidden"></div>
    </section>
</div>

<!-- Tweetleri Gösterme Alanı -->
<div class="tweets-container" id="tweetsContainer">
    <!-- Burada tıklanan kullanıcıya ait tweetler gösterilecek -->
</div>

<!-- Paylaşım Paneli -->
<div id="sharePanel">
    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="source_page" value="home">
        <div class="profile-container">
            <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : 'default-profile.jpg' }}" alt="Profile Image" class="profile-image">
            <div>
                <textarea name="content" placeholder="What’s happening?" required></textarea>
            </div>
        </div>

        <label for="media">Add Media (Image or Video)</label>
        <input type="file" name="media" id="media_path" accept="image/*,video/*">

        <div class="buttons">
            <button type="submit">Paylaş</button>
            <button type="button" onclick="closeSharePanel()">Close</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('searchbox').addEventListener('input', function () {
        let query = this.value;
        let resultsDiv = document.getElementById('searchResults');

        if (query.length > 0) {
            fetch("{{ route('explore.search') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ query: query })
            })
                .then(response => response.json())
                .then(data => {
                    let resultsHTML = '';
                    data.forEach(user => {
                        resultsHTML += `
                            <div class="result-item" onclick="viewUserTweets(${user.id})">
                                <img src="${user.profile_picture ? '/storage/' + user.profile_picture : 'default-profile.jpg'}" alt="Profile Image">
                                <p>${user.name}</p>
                            </div>
                        `;
                    });

                    resultsDiv.innerHTML = resultsHTML;

                    if (resultsHTML.trim() !== '') {
                        resultsDiv.classList.add('show');
                    } else {
                        resultsDiv.classList.remove('show');
                    }
                });
        } else {
            resultsDiv.classList.remove('show');
        }
    });

    function viewUserTweets(userId) {
        // Kullanıcının tweetlerini al
        fetch(`/user/${userId}/tweets`)
            .then(response => response.json())
            .then(tweets => {
                let tweetsHTML = '';
                tweets.forEach(tweet => {
                    tweetsHTML += `
                        <div class="tweet">
                            <img src="${tweet.user.profile_picture ? '/storage/' + tweet.user.profile_picture : 'default-profile.jpg'}" alt="Profile Image">
                            <div class="tweet-content">
                                <p>${tweet.content}</p>
                            </div>
                        </div>
                    `;
                });
                document.getElementById('tweetsContainer').innerHTML = tweetsHTML;
            });
    }

    function openSharePanel() {
        document.getElementById('sharePanel').style.display = 'flex';
    }

    function closeSharePanel() {
        document.getElementById('sharePanel').style.display = 'none';
    }
</script>

</body>
</html>
