<?php
namespace App\Models;

class FirebaseModel
{
    protected $firestore;

    public function __construct($firestore)
    {
        $this->firestore = $firestore;
    }

    public function collection($name)
    {
        return $this->firestore->collection($name);
    }
}
