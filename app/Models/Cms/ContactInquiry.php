<?php

namespace App\Models\Cms;

use Database\Factories\Cms\ContactInquiryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    /** @use HasFactory<ContactInquiryFactory> */
    use HasFactory;

    protected $fillable = ['inquiry_type', 'name', 'email', 'school_name', 'role', 'message'];
}
