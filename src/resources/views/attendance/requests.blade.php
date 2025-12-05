@extends('layouts.app')

@section('title', '申請一覧')

@section('content')
<div class="container">

    <h2>申請一覧</h2>

    {{-- --- 承認待ち一覧（FN031） --- --}}
    <h3 class="mt-4">承認待ち</h3>

    @if($pending->count() === 0)
        <p>承認待ちの申請はありません。</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>日付</th>
                    <th>修正内容</th>
                    <th>申請日時</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pending as $req)
                <tr>
                    <td>{{ $req->attendance->date }}</td>
                    <td>
                        出勤：{{ $req->new_clock_in ?? '—' }}<br>
                        退勤：{{ $req->new_clock_out ?? '—' }}<br>
                        備考：{{ $req->new_note ?? '—' }}
                    </td>
                    <td>{{ $req->created_at }}</td>
                    <td>
                        <a href="{{ route('attendance.detail', $req->attendance->date) }}"
                           class="btn btn-sm btn-info">
                           詳細
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif


    {{-- --- 承認済み一覧（FN032） --- --}}
    <h3 class="mt-4">承認済み</h3>

    @if($approved->count() === 0)
        <p>承認済みの申請はありません。</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>日付</th>
                    <th>修正内容</th>
                    <th>承認日時</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach($approved as $req)
                <tr>
                    <td>{{ $req->attendance->date }}</td>
                    <td>
                        出勤：{{ $req->new_clock_in ?? '—' }}<br>
                        退勤：{{ $req->new_clock_out ?? '—' }}<br>
                        備考：{{ $req->new_note ?? '—' }}
                    </td>
                    <td>{{ $req->updated_at }}</td>
                    <td>
                        <a href="{{ route('attendance.detail', $req->attendance->date) }}"
                           class="btn btn-sm btn-info">
                            詳細
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>
@endsection
