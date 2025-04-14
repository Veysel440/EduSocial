<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesajlar</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/home/home.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/message/messages.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto&display=swap" rel="stylesheet">
    <style>
        /* General Styles */
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #1a2a44; /* Lacivert arka plan */
            color: #fff; /* Beyaz metin */
        }

        h3 {
            color: #fff;
            font-size: 1.5em;
        }

        /* Left Menu (for sidebar) */
        .flexcontainer {
            display: flex;
            min-height: 100vh;
            padding: 20px;
            background-color: #1a2a44; /* Lacivert arka plan */
        }

        .messages-wrapper {
            display: flex;
            flex: 1;
            gap: 20px;
        }

        .left-side {
            flex: 0 0 30%;
            background-color: #0f1e35; /* Koyu lacivert */
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .right-side {
            flex: 1;
            padding: 20px;
            border-radius: 8px;
            background-color: #162e4d; /* Lacivert tonunda */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #334d73; /* Mavi tonunda */
            color: #fff;
        }

        .form-control:focus {
            background-color: #2d4a66; /* Koyu mavi odak rengi */
            border-color: #4fa3f7;
        }

        .btn {
            background-color: #1d3a56;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #145a86;
        }

        /* Message List Styles */
        .messages-list {
            max-height: 500px;
            overflow-y: auto;
        }

        .message {
            display: flex;
            padding: 12px;
            margin-bottom: 10px;
            background-color: #3a5378; /* Mavi tonunda */
            border-radius: 8px;
            border-left: 5px solid #1d3a56; /* Koyu mavi */
            transition: background-color 0.3s;
        }

        .message.read {
            background-color: #334e75; /* Okunmuş mesajlar için daha koyu mavi */
        }

        .message:hover {
            background-color: #1f2a3d; /* Hover etkisi */
        }

        .message-profile {
            margin-right: 15px;
        }

        .message-profile img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 50%;
        }

        .message-content {
            flex: 1;
        }

        .message-time {
            display: block;
            font-size: 0.85rem;
            color: #bbb;
            margin-top: 5px;
        }

        /* User Search Dropdown */
        .user-list {
            position: absolute;
            background-color: #2d4a66; /* Koyu mavi dropdown */
            width: 100%;
            border: 1px solid #1f2a3d;
            border-radius: 5px;
            max-height: 200px;
            overflow-y: auto;
            z-index: 9999;
        }

        .user-list li {
            padding: 12px;
            display: flex;
            align-items: center;
            cursor: pointer;
            border-bottom: 1px solid #1f2a3d;
            color: #fff;
        }

        .user-list li:hover {
            background-color: #1f2a3d; /* Hover rengi */
        }

        .user-list li img {
            width: 35px;
            height: 35px;
            margin-right: 10px;
            object-fit: cover;
            border-radius: 50%;
        }

        /* Styling for empty results */
        .user-list li.no-result {
            text-align: center;
            color: #bbb;
        }

        /* Remove Divider (the middle line) */
        .divider {
            display: none;
        }
    </style>
</head>
<body>

@include('partials.leftverticalmenu')

<div class="flexcontainer">
    <div class="messages-wrapper">
        <div class="left-side">
            <div class="message-detail">
                <h3>Mesaj Gönder</h3>
                <form action="{{ route('messages.store') }}" method="POST" id="message-form">
                    @csrf
                    <div class="form-group">
                        <label for="receiver_id">Kime</label>
                        <input type="text" name="receiver_id" id="receiver_id" placeholder="Kullanıcı adı" class="form-control" required>
                        <ul id="user-list" class="user-list"></ul>
                    </div>
                    <div class="form-group">
                        <label for="message_text">Mesaj</label>
                        <textarea name="message_text" class="form-control" placeholder="Mesajınızı buraya yazın" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Gönder</button>
                </form>
            </div>
        </div>

        <div class="right-side">
            <div class="messages-list">
                <h3>Mesajlarınız</h3>
                @foreach($messages as $message)
                    <div class="message {{ $message->read_status ? 'read' : 'unread' }}" data-id="{{ $message->id }}">
                        <div class="message-profile">
                            <img src="{{ $message->sender->profile_picture }}" alt="{{ $message->sender->name }}" class="profile-photo">
                        </div>
                        <div class="message-content">
                            <p><strong>{{ $message->sender->name }}</strong>: {{ $message->message_text }}</p>
                            <span class="message-time">{{ $message->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelector('#message-form').addEventListener('submit', function(e) {
        e.preventDefault();

        const receiverId = document.getElementById('receiver_id').value;
        const messageText = document.querySelector('textarea[name="message_text"]').value;

        const formData = new FormData();
        formData.append('receiver_id', receiverId);
        formData.append('message_text', messageText);
        formData.append('_token', '{{ csrf_token() }}');

        fetch('{{ route('messages.store') }}', {
            method: 'POST',
            body: formData,
        })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert('Mesaj başarıyla gönderildi!');
                    document.querySelector('#message-form').reset();
                    document.getElementById('user-list').innerHTML = '';
                } else {
                    alert('Mesaj gönderilirken bir hata oluştu: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Hata:', error);
                alert('Mesaj gönderilirken bir hata oluştu!');
            });
    });

    document.getElementById('receiver_id').addEventListener('input', function() {
        const query = this.value;

        if (query.length < 1) {
            document.getElementById('user-list').innerHTML = '';
            return;
        }

        fetch(`/messages/search-users?query=${query}`)
            .then(response => response.json())
            .then(data => {
                const userList = document.getElementById('user-list');
                userList.innerHTML = '';

                if (data.length > 0) {
                    data.forEach(user => {
                        const listItem = document.createElement('li');
                        const profileImage = document.createElement('img');
                        profileImage.src = user.profile_picture;
                        profileImage.alt = user.name;

                        listItem.appendChild(profileImage);
                        listItem.appendChild(document.createTextNode(user.name));
                        listItem.setAttribute('data-id', user.id);

                        listItem.addEventListener('click', function() {
                            document.getElementById('receiver_id').value = user.name;
                            userList.innerHTML = '';
                        });

                        userList.appendChild(listItem);
                    });
                } else {
                    const noResult = document.createElement('li');
                    noResult.textContent = 'Kullanıcı bulunamadı.';
                    noResult.classList.add('no-result');
                    userList.appendChild(noResult);
                }
            })
            .catch(error => console.error('Hata:', error));
    });
</script>

</body>
</html>
