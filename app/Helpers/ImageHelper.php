<?php
namespace App\Helpers;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
class ImageHelper {
    public static function upload(UploadedFile $file): string {
        $dir=public_path('uploads'); File::ensureDirectoryExists($dir);
        $name=Str::uuid().'.webp';
        $image=imagecreatefromstring(file_get_contents($file->getRealPath()));
        if (!$image) abort(422,'Gambar tidak valid.');
        $w=imagesx($image); $h=imagesy($image);
        $ratio=min(1,1000/max($w,$h)); $thumb=imagescale($image,max(1,(int)($w*$ratio)),max(1,(int)($h*$ratio)));
        imagewebp($thumb,$dir.'/'.$name,85); imagedestroy($image); imagedestroy($thumb);
        return 'uploads/'.$name;
    }
    public static function delete(?string $path): void {
        if ($path && preg_match('~^uploads/[a-zA-Z0-9.-]+$~',$path)) File::delete(public_path($path));
    }
}
