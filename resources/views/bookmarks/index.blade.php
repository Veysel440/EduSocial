<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Bookmarks</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/home/home.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/share/share.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto&display=swap" rel="stylesheet">
</head>
<body>
<div id="totop"></div>
<a href="#totop" class="fa fa-arrow-up" id="fixedarrow"></a>

@include('partials.leftverticalmenu')

<div class="flexcontainer">
    <div class="middlecontainer">
        <!-- Bookmarked Tweets Section -->
        @foreach($bookmarks as $bookmark)
            @if($bookmark->post)
                <div class="tweet">
                    <div class="tweet-header">
                        @if($bookmark->post->user)
                            <!-- Profil fotoğrafı boyutunu belirliyoruz burada -->
                            <img src="{{ $bookmark->post->user->profile_picture ? asset('storage/' . $bookmark->post->user->profile_picture) : asset('images/default-profile.jpg') }}"
                                 alt="Profile Image"
                                 class="profile-image" style="width: 50px; height: 50px; object-fit: cover;">
                            <span>{{ $bookmark->post->user->name }}</span>
                        @else
                            <img src="{{ asset('images/default-profile.jpg') }}" alt="Profile Image" class="profile-image" style="width: 50px; height: 50px; object-fit: cover;">
                            <span>Unknown User</span>
                        @endif
                    </div>
                    <!-- Tweet içeriği -->
                    <p>{{ $bookmark->post->content }}</p>
                    @if($bookmark->post->media_path)
                        @if(in_array(pathinfo($bookmark->post->media_path, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif']))
                            <img src="{{ asset('storage/' . $bookmark->post->media_path) }}" alt="Image" class="tweet-media" style="width: 100%; max-width: 600px; height: auto; border-radius: 8px;">
                        @elseif(in_array(pathinfo($bookmark->post->media_path, PATHINFO_EXTENSION), ['mp4', 'webm', 'ogg']))
                            <video controls class="tweet-media" style="width: 100%; max-width: 600px; height: auto; border-radius: 8px;">
                                <source src="{{ asset('storage/' . $bookmark->post->media_path) }}" type="video/{{ pathinfo($bookmark->post->media_path, PATHINFO_EXTENSION) }}">
                                Your browser does not support the video tag.
                            </video>
                        @endif
                    @endif
                    <div class="tweet-actions">
                        <form action="{{ route('bookmarks.destroy', $bookmark->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="fa fa-bookmark" style="border: none; background: none;"></button>
                        </form>
                    </div>
                </div>
            @else
                <p>Bu bookmark artık bir gönderiye bağlı değil.</p>
            @endif
        @endforeach
    </div>
</div>

<!-- Share Panel -->
<div id="sharePanel" style="display: none;">
    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="source_page" value="bookmarks">
        <div class="profile-container">
            <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : 'default-profile.jpg' }}" alt="Profile Image" class="profile-image" style="width: 50px; height: 50px; object-fit: cover;">
            <div>
                <textarea name="content" placeholder="What’s happening?" required></textarea>
            </div>
        </div>

        <label for="media">Add Media (Image or Video)</label>
        <input type="file" name="media_path" id="media_path" accept="image/*,video/*">

        <div class="buttons">
            <button type="submit">Paylaş</button>
            <button type="button" onclick="closeSharePanel()">Close</button>
        </div>
    </form>
</div>

<script>
    function openSharePanel() {
        document.getElementById('sharePanel').style.display = 'flex';
    }

    function closeSharePanel() {
        document.getElementById('sharePanel').style.display = 'none';
    }
</script>

</body>
</html>
