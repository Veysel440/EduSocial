<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Twitter Profile</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/twitterprofile/post_edit.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/twitterprofile/profile.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/tweet/tweet.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto&display=swap" rel="stylesheet">
</head>

<body>
<div id="totop"></div>
<a href="#totop" class="fa fa-arrow-up" id="fixedarrow"></a>

@include('partials.leftverticalmenu')

<div class="edit-tweet-container">
    <h3>Tweet Düzenle</h3>

    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <textarea name="content" rows="4" placeholder="Tweet içeriğini buraya yazın">{{ $post->content }}</textarea><br>

        <label for="media">Yeni Medya (Fotoğraf / Video)</label>
        <input type="file" name="media" accept="image/*,video/*"><br>

        @if($post->media_path)
            <img src="{{ asset('storage/' . $post->media_path) }}" alt="Current Media" class="current-media">
        @endif

        <button type="submit">Tweet'i Güncelle</button>
    </form>

    <form action="{{ route('posts.delete', $post->id) }}" method="POST" onsubmit="return confirm('Bu tweeti silmek istediğinizden emin misiniz?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="delete-btn">Tweet'i Sil</button>
    </form>
</div>

</body>
</html>
