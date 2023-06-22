<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = ['names', 'amountNeeded', 'age', 'dob', 'childStatus', 'childGender', 'childClass','childHobbies', 'childProfession','childDish','contactPersonName','contactPersonPhone','contactPersonEmail','contactPersonRelation','childAddress','childActive','supportLink','childImage','childStory','user_id'];

    public function scopeFilter($query, array $filters) {
        if($filters['childStatus'] ?? false) {
            $query->where('childStatus', 'like', '%' . request('childStatus') . '%');
        }

        if($filters['search'] ?? false) {
            $query->where('names', 'like', '%' . request('search') . '%')
            ->orWhere('childGender', 'like', '%' . request('search') . '%')
            ->orWhere('childHobbies', 'like', '%' . request('search') . '%')
            ->orWhere('childProfession', 'like', '%' . request('search') . '%')
            ->orWhere('childStatus', 'like', '%' . request('search') . '%');
        }
    }

    // Relationship to user
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
