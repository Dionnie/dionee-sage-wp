<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class SingleResources extends Composer
{
    protected static $views = ['single-resources'];

    public function with()
    {
        return [
            'has_quiz'        => get_field('has_quiz'),
            'quiz'            => $this->quiz(),
            'question'        => $this->question(),
            'question_type'   => $this->questionType(),
            'multiple_choice' => $this->multipleChoice(),
            'correct_answer'  => $this->correctAnswer(),
        ];
    }

    protected function quiz()
    {
        return get_field('quiz') ?: [];
    }

    protected function question()
    {
        return get_field('quiz')['question'] ?? null;
    }

    protected function questionType()
    {
        return get_field('quiz')['question_type'] ?? null;
    }

    protected function multipleChoice()
    {
        return get_field('quiz')['multiple_choice'] ?? [];
    }

    protected function correctAnswer()
    {
        return get_field('quiz')['correct_answer'] ?? null;
    }
}
