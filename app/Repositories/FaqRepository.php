<?php

namespace App\Repositories;

use App\Models\Faq;

class FaqRepository
{
    public function create(array $data)
    {
        return Faq::create($data);
    }

    public function update(Faq $faq, array $data)
    {
        return $faq->update($data);
    }

    public function delete(Faq $faq)
    {
        return $faq->delete();
    }
}