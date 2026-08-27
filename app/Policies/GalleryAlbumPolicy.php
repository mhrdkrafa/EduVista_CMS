<?php

namespace App\Policies;

use App\Models\GalleryAlbum;
use App\Models\User;

class GalleryAlbumPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_gallery_album');
    }

    public function view(User $user, GalleryAlbum $album): bool
    {
        return $user->hasPermissionTo('view_gallery_album');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_gallery_album');
    }

    public function update(User $user, GalleryAlbum $album): bool
    {
        return $user->hasPermissionTo('update_gallery_album');
    }

    public function delete(User $user, GalleryAlbum $album): bool
    {
        return $user->hasPermissionTo('delete_gallery_album');
    }
}
