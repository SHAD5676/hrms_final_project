@extends("backend.layouts.master")

@section("content")
<div class="content-wrapper">
    <div class="content-header sty-one">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Holiday Calendar</h1>
            <a href="{{ route('admin.holidays.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Add Holiday</a>
        </div>
    </div>

    <div class="content">
        @if($holidays->isEmpty())
            <div class="alert alert-info text-center">
                No holidays found. Click "Add Holiday" to create one.
            </div>
        @else
            <div class="row">
                @foreach($holidays as $h)
                <div class="col-md-4">
                    <div class="card m-b-3">
                        <div class="card-body text-center">
                            <h2 class="text-primary"><i class="fa fa-gift"></i></h2>
                            
                            <h4>{{ $h->title }}</h4>
                            
                            <p class="text-muted">
                                {{ \Carbon\Carbon::parse($h->start_date)->format('d M, Y') }}
                                <br>
                                <span class="badge badge-info">{{ \Carbon\Carbon::parse($h->start_date)->format('l') }}</span>
                            </p>

                            <form action="{{ route('admin.holidays.destroy', $h->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger btn-rounded" onclick="return confirm('Delete this holiday?')">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection