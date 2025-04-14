<div class="admin-sidebar">
    <h2>Admin Paneli</h2>
    <ul>
        <li><a href="{{ route('admin.index') }}"><i class="fas fa-home"></i>Anasayfa</a></li>
        <li><a href="{{ route('admin.users.index') }}"><i class="fas fa-users"></i> Kullanıcı Yönetimi</a></li>
        <li><a href="{{ route('admin.posts.index') }}"><i class="fas fa-file-alt"></i> Gönderi Yönetimi</a></li>
        <li><a href="{{ route('admin.notifications.index') }}"><i class="fas fa-bell"></i> Bildirimler</a></li>
        <li><a href="{{ route('admin.comments.index') }}"><i class="fas fa-chart-bar"></i> Yorum Yönetimi</a></li>
    </ul>
</div>
