<?php

namespace App\Enums;

enum HakAkses:string
{
    case ADMIN = 'admin';

    case PETUGAS = 'petugas';

    case PENGGUNA = 'pengguna';

    //untuk formating tampilan di tabel
    public function label() 
    {
        return match ($this){
            self::ADMIN => 'admin' ,
            self::PETUGAS => 'petugas' ,
            self::PENGGUNA => 'pengguna'
        };
    }
}
