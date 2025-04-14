<div class="leftverticalmenu">
    <ul>
        <li><a href="{{ route('home') }}"><i class="fa fa-home" id="icons"></i>Anasayfa</a></li>
        <li><a href="{{ route('explore') }}" class="{{ request()->is('explore') ? 'active' : '' }}"><i class="fa fa-hashtag" id="icons"></i>Keşfetmek</a></li>
        <li><a href="{{ route('notifications.index') }}" class="{{ request()->is('notifications') ? 'active' : '' }}"><i class="fa fa-bell" id="icons"></i>Bildirimler</a></li>
        <li><a href="{{ route('messages.index') }}" class="{{ request()->is('messages') ? 'active' : '' }}"><i class="fa fa-envelope" id="icons"></i>Mesajlar</a></li>
        <li><a href="{{ route('bookmarks') }}" class="{{ request()->is('bookmarks') ? 'active' : '' }}"><i class="fa fa-bookmark" id="icons"></i>Bookmarks</a></li>
        <li><a href="{{ route('profile') }}" class="{{ request()->is('profile') ? 'active' : '' }}"><i class="fa fa-user" id="icons"></i>Profil</a></li>
        <figure onclick="openSharePanel()" class="share-figure">
            <span class="share-button">Paylaşım</span>
        </figure>
    </ul>
</div>
