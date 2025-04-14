<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/home/home.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/notification/notifications.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto&display=swap" rel="stylesheet">
    <style>
        .notification {
            display: flex;
            align-items: center;
            background-color: #f9f9f9;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .notification:hover {
            background-color: #f1f1f1;
        }
        .notification.read {
            background-color: #e0e0e0;
        }
        .notification .profile-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
        }
        .notification .content {
            flex-grow: 1;
        }
        .notification .content p {
            font-size: 16px; /* Font size increased for better visibility */
            margin: 0;
            font-weight: bold; /* Set to bold for more prominence */
            color: #1DA1F2; /* Set text color to blue to make it more noticeable */
        }
        .notification .content .notification-time {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }
        .notification .action-button {
            background-color: #1DA1F2;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            cursor: pointer;
            text-align: center;
        }
        .notification .action-button:hover {
            background-color: #0d8baf;
        }
        .header-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-title h2 {
            margin: 0;
            font-size: 24px;
        }
        .notification-type {
            font-weight: bold;
            font-size: 18px;
            margin-top: 20px;
            cursor: pointer;
        }
        /* Active Tab Style */
        .active-tab {
            color: #1DA1F2;
            font-weight: bold;
        }
        .notification-section {
            margin-top: 20px;
        }
    </style>
</head>
<body>
@include('partials.leftverticalmenu')

<div class="flexcontainer">
    <div class="middlecontainer">
        <div class="header-title">
            <h2>Bildirimler</h2>
            <div>
                <span id="post-notifications-tab" class="notification-type active-tab">Gönderi Bildirimleri</span>
                <span id="message-notifications-tab" class="notification-type" style="margin-left: 30px;">Mesaj Bildirimleri</span>
            </div>
        </div>

        <section id="post-notifications" class="notification-section">
            <div class="user-notifications">
                <h3>Gönderi Bildirimleri</h3>
                @foreach($postNotifications ?? [] as $notification)
                    <div class="notification {{ $notification->read_status ? 'read' : 'unread' }}" data-id="{{ $notification->id }}">
                        <img src="{{ $notification->user->profile_picture ? asset('storage/' . $notification->user->profile_picture) : 'default-profile.jpg' }}"
                             alt="Profile Image"
                             class="profile-img">
                        <div class="content">
                            <p><strong>{{ $notification->user->name }}</strong> {{ $notification->notification_text }}</p>
                            <span class="notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="message-notifications" class="notification-section" style="display: none;">
            <div class="user-notifications">
                <h3>Mesaj Bildirimleri</h3>
                @foreach($messageNotifications ?? [] as $notification)
                    <div class="notification {{ $notification->read_status ? 'read' : 'unread' }}" data-id="{{ $notification->id }}">
                        <img src="{{ $notification->user->profile_picture ? asset('storage/' . $notification->user->profile_picture) : 'default-profile.jpg' }}"
                             alt="Profile Image"
                             class="profile-img">
                        <div class="content">
                            <p><strong>{{ $notification->user->name }}</strong> {{ $notification->notification_text }}</p>
                            <span class="notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</div>

<script>
    document.getElementById('post-notifications-tab').addEventListener('click', () => {
        document.getElementById('post-notifications').style.display = 'block';
        document.getElementById('message-notifications').style.display = 'none';
        document.getElementById('post-notifications-tab').classList.add('active-tab');
        document.getElementById('message-notifications-tab').classList.remove('active-tab');
    });

    document.getElementById('message-notifications-tab').addEventListener('click', () => {
        document.getElementById('post-notifications').style.display = 'none';
        document.getElementById('message-notifications').style.display = 'block';
        document.getElementById('message-notifications-tab').classList.add('active-tab');
        document.getElementById('post-notifications-tab').classList.remove('active-tab');
    });

    document.querySelectorAll('.notification.unread').forEach(notification => {
        notification.addEventListener('click', () => {
            const notificationId = notification.getAttribute('data-id');
            fetch(`/notifications/${notificationId}/mark-as-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                },
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        notification.classList.remove('unread');
                        notification.classList.add('read');
                    }
                })
                .catch(error => console.error('Hata:', error));
        });
    });
</script>

</body>
</html>
