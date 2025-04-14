<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/home/home.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/share/share.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/comment/comments.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto&display=swap" rel="stylesheet">
</head>
<body>
<div id="totop"></div>
<a href="#totop" class="fa fa-arrow-up" id="fixedarrow"></a>

@include('partials.leftverticalmenu')

<div class="flexcontainer">
    <div class="middlecontainer">
        <section class="tweets">

            <a href="?type=">TÜMÜ</a>
            <a href="?type=öğrenci">ÖĞRENCİ</a>
            <a href="?type=mezun">MEZUN</a>
            <a href="?type=veli">VELİ</a>
            @foreach($posts->reverse() as $post)
                <div class="tweet">
                    <div class="tweet-header">
                        @if($post->users)
                            <img src="{{ $post->users->profile_picture ? asset('storage/' . $post->users->profile_picture) : asset('images/default-profile.jpg') }}"
                                 alt="Profile Image"
                                 class="profile-image">
                            <span>{{ $post->users->name }}</span>
                        @else
                            <img src="{{ asset('images/default-profile.jpg') }}" alt="Profile Image" class="profile-image">
                            <span>Unknown User</span>
                        @endif
                    </div>
                    <p>{{ $post->content }}</p>
                    @if($post->media_path)
                        <img src="{{ asset('storage/' . $post->media_path) }}" alt="Media" class="tweet-media" style="width: 400px; height: auto; object-fit: cover;">
                    @endif
                    <div class="tweet-actions">
                        <!-- Beğen Butonu -->
                        <i class="fa fa-heart" id="like-icon-{{ $post->id }}"
                           onclick="toggleLike({{ $post->id }})"
                           style="color: {{ auth()->user()->likes->contains($post->id) ? 'red' : '' }};">
                            <span class="like-count" id="like-count-{{ $post->id }}">{{ $post->likes ? $post->likes->count() : 0 }}</span>
                        </i>
                        <i class="fa fa-comment" onclick="openCommentPanel({{ $post->id }})">
                            <span class="comment-count comment-count-{{ $post->id }}">{{ $post->comments ? $post->comments->count() : 0 }}</span>
                        </i>
                        <i class="fa fa-retweet"></i>
                        <!-- Yer imi Butonu -->
                        <i class="fa fa-bookmark" id="bookmark-icon-{{ $post->id }}"
                           onclick="toggleBookmark({{ $post->id }})"
                           style="color: {{ auth()->user()->bookmarks->contains($post->id) ? 'yellow' : '' }};">
                        </i>
                    </div>

                    <!-- Yorum Modalı (Yorum Yazma ve Görüntüleme) -->
                    <div id="commentModal-{{ $post->id }}" class="comment-modal" style="display: none;">
                        <div class="modal-content">
                            <span class="close" onclick="closeCommentModal({{ $post->id }})">&times;</span>
                            <div class="comment-header">
                                <img src="{{ Auth::user()->profile_picture }}" alt="Profil Fotoğrafı" class="profile-image">
                                <p class="user-name">{{ Auth::user()->name }}</p>
                            </div>
                            <textarea id="commentText-{{ $post->id }}" placeholder="Yorumunuzu yazın..." class="comment-input"></textarea>
                            <div class="modal-buttons">
                                <button class="submit-btn" onclick="submitComment({{ $post->id }})">Yorum Yap</button>
                                <button class="close-btn" onclick="closeCommentModal({{ $post->id }})">Kapat</button>
                            </div>

                            <div class="comment-section" id="comments-section-{{ $post->id }}">
                                @foreach($post->comments as $comment)
                                    <div class="comment">
                                        <div class="comment-user">
                                            <img src="{{ $comment->user->profile_picture }}" alt="Kullanıcı Fotoğrafı" class="user-photo" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                            <p class="user-name">{{ $comment->user->name }}</p>
                                        </div>
                                        <p class="comment-text">{{ $comment->comment_text }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>
    </div>
</div>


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

    function openCommentPanel(postId) {
        const commentModal = document.getElementById('commentModal-' + postId);
        commentModal.style.display = 'flex';
    }

    function closeCommentModal(postId) {
        const commentModal = document.getElementById('commentModal-' + postId);
        commentModal.style.display = 'none';
    }

    function submitComment(postId) {
        const commentText = document.getElementById('commentText-' + postId).value;

        if (commentText.trim()) {
            fetch("{{ route('comments.store') }}", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                },
                body: JSON.stringify({
                    post_id: postId,
                    comment_text: commentText
                })
            }).then(response => response.json()).then(data => {
                if (data.status === 'success') {
                    const commentCount = document.querySelector('.comment-count-' + postId);
                    const currentCount = parseInt(commentCount.textContent);
                    commentCount.textContent = currentCount + 1;  // Yorum sayısını güncelle

                    const commentSection = document.querySelector(`#commentModal-${postId} .comment-section`);
                    const newComment = document.createElement('div');
                    newComment.classList.add('comment');
                    newComment.innerHTML = `
                <div class="comment-user">
                    <img src="${data.comment.user.profile_picture}" alt="Kullanıcı Fotoğrafı" class="user-photo">
                    <p class="user-name">${data.comment.user.name}</p>
                </div>
                <p class="comment-text">${data.comment.comment_text}</p>
                `;
                    commentSection.appendChild(newComment);

                    document.getElementById('commentText-' + postId).value = '';  // Yorum yazma kutusunu temizle
                    closeCommentModal(postId);  // Yorum penceresini kapat
                } else {
                    alert('Yorum eklenirken bir hata oluştu!');
                }
            }).catch(err => {
                alert('Yorumunuz kaydedilemedi!');
            });
        } else {
            alert("Yorum boş olamaz!");
        }
    }

    function openSharePanel() {
        document.getElementById('sharePanel').style.display = 'flex';
    }

    function closeSharePanel() {
        document.getElementById('sharePanel').style.display = 'none';
    }


    function toggleBookmark(postId) {
        const bookmarkIcon = document.getElementById('bookmark-icon-' + postId);

        if (bookmarkIcon.style.color === 'yellow') {
            bookmarkIcon.style.color = '';
        } else {
            bookmarkIcon.style.color = 'yellow';
        }

        fetch("{{ route('posts.bookmark') }}", {
            method: "POST",
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                post_id: postId
            })
        })
            .then(response => response.json())
            .catch(error => {
                console.error('Hata:', error);
            });
    }

    function toggleLike(postId) {
        const likeIcon = document.getElementById('like-icon-' + postId);
        const likeCount = document.getElementById('like-count-' + postId);

        fetch(`/post/${postId}/like`, {
            method: "POST",
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            body: JSON.stringify({
                post_id: postId
            })
        })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    likeCount.textContent = data.like_count;

                    if (data.liked) {
                        likeIcon.style.color = 'red';
                    } else {
                        likeIcon.style.color = '';
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }

</script>
</body>
</html>
