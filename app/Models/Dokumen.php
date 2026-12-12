<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Dokumen extends Model { protected $table = 'dokumens'; protected $guarded = [];
    public function previewUrl(): ?string {
        $url = $this->tautan ?? '';
        if (preg_match('~^https://drive\.google\.com/(?:file/(?:u/\d+/)?d/|open\?id=)([\w-]+)~', $url, $m))
            return "https://drive.google.com/file/d/$m[1]/preview";
        if (preg_match('~^https://docs\.google\.com/(document|spreadsheets|presentation)/(?:u/\d+/)?d/([\w-]+)~', $url, $m))
            return "https://docs.google.com/$m[1]/d/$m[2]/preview";
        return null;
    }
}
