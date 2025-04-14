<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Twitter Profile</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/twitterprofile/profile.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/profile/profile-edit.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/share/share.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/tweet/tweet.css') }}">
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
        <section class="headsec">
            <i class="fa fa-arrow-left" id="fa-arrow-left"></i>
            <div>
                <h3>{{ $user->name }}</h3>
                <span>{{ $posts->count() }} Tweets</span>
            </div>
        </section>

        <section class="twitterprofile">
            <div class="headerprofileimage" style="display: flex; align-items: center; justify-content: space-between;">
                <!-- Profil Resmi -->
                <div style="display: flex; align-items: center;">
                    <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : 'default-profile.jpg' }}"
                         alt="Profile Image"
                         class="profile-image"
                         style="width: 70px; height: 70px; object-fit: cover; border-radius: 50%; margin-right: 10px;">
                </div>

                <!-- Edit Profile Butonu Sola Alındı -->
                <div class="editprofile" onclick="openEditPanel()"
                     style="margin: 0 auto; transform: translateX(-30px); padding: 8px 16px; background-color: #1DA1F2; color: white; border-radius: 20px; cursor: pointer; display: inline-block;">
                    Edit Profile
                </div>
            </div>

            <div class="bio" style="margin-top: 10px;">
                <div class="handle">
                    <h3>{{ $user->name }}</h3>
                    <span>{{ $user->email }}</span><br>
                    <span>{{ $user->class_or_department }}</span>
                </div>
                <p>{{ $user->about }}</p>
                <div class="nawa"></div>
            </div>
        </section>

        <!-- Tweets Section -->
        <section class="tweets" style="width: 100%; max-width: 600px; margin: 0; padding: 20px;">
            @foreach($posts->reverse() as $post)
                <div class="tweet" style="background-color: #ffffff; border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin-bottom: 20px; text-align: left; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);">

                    <!-- Tweet Başlığı -->
                    <div class="tweet-header" style="display: flex; align-items: center;">
                        @if($post->users)
                            <div style="display: flex; align-items: center;">
                                <img src="{{ $post->users->profile_picture ? asset('storage/' . $post->users->profile_picture) : asset('images/default-profile.jpg') }}"
                                     alt="Profile Image"
                                     style="width: 40px; height: 40px; border-radius: 50%; margin-right: 10px;">
                                <span style="font-size: 16px; font-weight: bold; color: #1a1a1a;">{{ $post->users->name }}</span>
                            </div>
                        @else
                            <div style="display: flex; align-items: center;">
                                <img src="{{ asset('images/default-profile.jpg') }}" alt="Profile Image" style="width: 40px; height: 40px; border-radius: 50%; margin-right: 10px;">
                                <span style="font-size: 16px; font-weight: bold; color: #1a1a1a;">Unknown User</span>
                            </div>
                        @endif
                    </div>

                    <!-- Tweet İçeriği -->
                    <div style="margin-top: 10px;">
                        <p style="margin: 0; font-size: 14px; color: #333333;">
                            <a href="{{ route('posts.edit', $post->id) }}" style="text-decoration: none; color: #1a0dab;">{{ $post->content }}</a>
                        </p>
                    </div>

                    <!-- Tweet Medyası -->
                    @if($post->media_path)
                        <div style="margin-top: 10px;">
                            <img src="{{ asset('storage/' . $post->media_path) }}" alt="Media" style="width: 100%; max-width: 100%; border-radius: 8px;">
                        </div>
                    @endif

                    <!-- Tweet İşlevleri (İkonlar) -->
                    <div class="tweet-actions" style="display: flex; align-items: center; gap: 30px; margin-top: 10px;">
                        <i class="fa fa-comment" onclick="openCommentPanel({{ $post->id }}, '{{ $post->users->name ?? 'Unknown User' }}', '{{ $post->users->profile_picture ? asset('storage/' . $post->users->profile_picture) : asset('images/default-profile.jpg') }}')" style="cursor: pointer; color: #555;">
                            <span class="comment-count comment-count-{{ $post->id }}" style="font-size: 14px; margin-left: 5px;">{{ $post->comments ? $post->comments->count() : 0 }}</span>
                        </i>
                        <i class="fa fa-retweet" style="cursor: pointer; color: #555;"></i>
                        <i class="fa fa-heart" id="like-icon-{{ $post->id }}"
                           onclick="toggleLike({{ $post->id }})"
                           style="cursor: pointer; color: {{ auth()->user()->likes->contains($post->id) ? 'red' : '#555' }};">
                            <span class="like-count" id="like-count-{{ $post->id }}" style="font-size: 14px; margin-left: 5px;">{{ $post->likes ? $post->likes->count() : 0 }}</span>
                        </i>
                        <i class="fa fa-bookmark" id="bookmark-icon-{{ $post->id }}" onclick="toggleBookmark({{ $post->id }})" style="cursor: pointer; color: {{ auth()->user()->bookmarks->contains($post->id) ? 'yellow' : '#555' }};"></i>
                    </div>

                    <!-- Yorum Paneli -->
                    <div id="commentModal-{{ $post->id }}" class="modal" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
                        <div class="modal-content">
                            <span class="close" onclick="closeCommentModal({{ $post->id }})" style="cursor: pointer; float: right; font-size: 20px;">&times;</span>

                            <div class="comment-user" style="display: flex; align-items: center; margin-bottom: 10px;">
                                <img src="{{ Auth::user()->profile_picture }}" alt="User Photo" style="width: 40px; height: 40px; border-radius: 50%; margin-right: 10px;">
                                <p class="user-name" style="font-size: 16px; font-weight: bold; margin: 0; color: #1a1a1a;">{{ Auth::user()->name }}</p>
                            </div>

                            <textarea id="commentText-{{ $post->id }}" placeholder="Yorumunuzu yazın..." style="width: 100%; height: 100px; padding: 10px; border-radius: 4px; border: 1px solid #ddd; margin-bottom: 10px;"></textarea>

                            <button class="submit-btn" onclick="submitComment({{ $post->id }})" style="background: #1da1f2; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;">Yorum Yap</button>
                            <button class="close-btn" onclick="closeCommentModal({{ $post->id }})" style="background: #ddd; color: #333; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; margin-left: 10px;">Kapat</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>
    </div>

    <div class="rightcontainer">
        <section class="searchbar">
            <a href="{{ route('logout') }}" class="logout-icon" title="Çıkış Yap" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fa fa-sign-out" aria-hidden="true"></i>
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </section>
    </div>
</div>

<div id="sharePanel">
    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" id="shareForm">
        @csrf
        <input type="hidden" name="source_page" value="profile">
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

<div id="editProfilePanel" class="edit-profile-panel">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="profile_picture">Profile Picture</label>
        <input type="file" id="profile_picture" name="profile_picture"><br>

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ $user->name }}"><br>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ $user->email }}"><br>

        <label for="about">About Me</label>
        <textarea id="about" name="about" rows="4">{{ $user->about }}</textarea><br>

        <!-- Yeni alanı ekliyoruz -->
        <label for="class_or_department">Class/Department</label>
        <input type="text" id="class_or_department" name="class_or_department" value="{{ $user->class_or_department }}"><br>

        <button type="submit">Save Changes</button>
        <button type="button" onclick="closeEditPanel()">Close</button>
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
                    // Update the comments count in the UI
                    const commentCount = document.querySelector('.comments-count-' + postId);
                    const currentCount = parseInt(commentCount.textContent);
                    commentCount.textContent = currentCount + 1;

                    const commentSection = document.querySelector(`#comments-section-${postId}`);
                    const newComment = document.createElement('div');
                    newComment.classList.add('comment');
                    newComment.innerHTML = `
                    <div class="comment-user">
                        <img src="${data.comment.user.profile_photo_url}" alt="User Photo" class="user-photo">
                        <p class="user-name">${data.comment.user.name}</p>
                    </div>
                    <p class="comment-text">${data.comment.comment_text}</p>
                `;
                    commentSection.appendChild(newComment);

                    // Clear the comments input and close the modal
                    document.getElementById('commentText-' + postId).value = '';
                    closeCommentModal(postId);
                } else {
                    alert('Yorum eklenirken bir hata oluştu!');
                }
            }).catch(err => {
                alert('Yorum eklenirken bir hata oluştu!');
            });
        } else {
            alert("Yorum boş olamaz!");
        }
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
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            body: JSON.stringify({
                post_id: postId
            })
        }).then(response => response.json()).catch(error => {
            console.error('Hata:', error);
        });
    }

    function openEditPanel() {
        document.getElementById('editProfilePanel').style.display = 'block';
    }

    function closeEditPanel() {
        document.getElementById('editProfilePanel').style.display = 'none';
    }

    function openSharePanel() {
        document.getElementById('sharePanel').style.display = 'block';
    }

    function closeSharePanel() {
        document.getElementById('sharePanel').style.display = 'none';
    }
</script>

</body>
</html>
