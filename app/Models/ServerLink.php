<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServerLink extends Model
{
    protected $table = 'server_links';

    protected $primaryKey = 'id';

    protected $fillable = [
        'link',
        'active',
    ];

    public static function getByLink($link)
    {
        return self::where(["link" => $link])->first();
    }

    public static function createByLink($link)
    {
        if(!self::getByLink($link)) {
            return self::insertGetId(["link" => $link]);
        }
    }

    public static function setActiveById($id, $active)
    {
        self::where("id", $id)
            ->update(["active" => $active]);
    }

    public static function deleteById($id)
    {
        self::where(["id" => $id])->delete();
    }

    public static function getList(){
        return self::orderBy("id", "desc")->get();
    }
}
