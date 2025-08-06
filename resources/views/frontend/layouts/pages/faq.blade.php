@extends('frontend.app')
@section('title', 'FAQ')

@section('content')
    <section>
        <div class="container">
            <div class="row">
                <div class="col-12 my-5 py-5">
                    <div class="card">
                        <div id="accordion">
                            @foreach ($faq as $item)
                                <div class="card">
                                    <div class="card-header">
                                        <a class="btn" data-bs-toggle="collapse" href="#collapse{{ $item->id }}">
                                            {{ $item->question }}
                                        </a>
                                    </div>
                                    <div id="collapse{{ $item->id }}" class="collapse" data-bs-parent="#accordion">
                                        <div class="card-body">
                                            {{ $item->answer }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
