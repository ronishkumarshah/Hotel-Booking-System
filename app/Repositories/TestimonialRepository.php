<?php

namespace App\Repositories;

use App\Models\Testimonial;

class TestimonialRepository
{
    public function getActive()
    {
        return Testimonial::active()->ordered()->get();
    }

    public function getAll()
    {
        return Testimonial::ordered()->get();
    }

    public function create(array $data)
    {
        return Testimonial::create($data);
    }

    public function update(Testimonial $testimonial, array $data)
    {
        $testimonial->update($data);
        return $testimonial;
    }

    public function delete(Testimonial $testimonial)
    {
        return $testimonial->delete();
    }

    public function find($id)
    {
        return Testimonial::findOrFail($id);
    }
}