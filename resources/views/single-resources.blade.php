@extends('layouts.app-canvas')

@section('content')

    @include('partials.page-header-2')
  <div class="page-container" >
    <h1>{!! get_the_title() !!}</h1>



    <div>
      {!! the_content() !!}


@if ($has_quiz)
    <section class="quiz-section">
        <h2 class="text-xl font-bold mb-2">Quiz</h2>

        @if ($question)
            <div class="mb-4">
                <strong>Question:</strong>
                <div>{!! $question !!}</div>
            </div>
        @endif

        @if ($question_type === 'Multiple Choice')
            <div class="mb-4">
                <strong>Choices:</strong>
                <ul class="list-disc list-inside">
                    @foreach ($multiple_choice as $item)
                        <li>{{ $item['choice'] }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($correct_answer)
            <div class="mt-4 text-green-700 font-semibold">
                Correct Answer: {{ $correct_answer }}
            </div>
        @endif
    </section>
@endif

     
    </div>
  </div>
@endsection