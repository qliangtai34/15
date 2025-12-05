@extends('layouts.admin')

@section('content')
<h2>修正申請一覧</h2>

@if (session('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>申請者</th>
            <th>日付</th>
            <th>状態</th>
            <th>申請日時</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($corrections as $correction)
        <tr>
            <td>{{ $correction->id }}</td>
            <td>{{ $correction->user->name }}</td>
            <td>{{ $correction->attendance->date }}</td>
            <td>{{ $correction->status }}</td>
            <td>{{ $correction->created_at }}</td>
            <td>
                <a href="{{ route('admin.corrections.show', $correction->id) }}" class="btn btn-primary btn-sm">詳細</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection