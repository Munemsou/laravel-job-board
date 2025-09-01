<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    public static function getAllJobs()
    {
        return [
            ['id' => 1, 'title' => 'Software Engineer', 'company' => 'Tech Corp'],
            ['id' => 2, 'title' => 'Product Manager', 'company' => 'Business Inc'],
            ['id' => 3, 'title' => 'UX Designer', 'company' => 'Creative LLC'],
        ];
    }
}
