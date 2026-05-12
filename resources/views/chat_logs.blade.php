@extends('layouts.app')

@section('title','Chat Logs')

@section('content')

    <div class="container">

        <h3>AI Chat Logs</h3>

        <table class="table table-bordered table-striped">

            <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Question</th>
                <th>Answer</th>
                <th>Rating</th>
                <th>Feedback</th>
                <th>Date</th>
            </tr>
            </thead>

            <tbody>

            @foreach($logs as $log)

                <tr>

                    <td>{{ $log->id }}</td>

                    <td>{{ $log->user_name }}</td>

                    <td style="max-width:300px">
                        {{ $log->question }}
                    </td>

                    <td style="max-width:450px">
                        {!! Str::limit($log->answer,200) !!}
                    </td>

                    <td>

                        @if($log->rating === 1)

                            👍 Helpful

                        @elseif($log->rating === 0)

                            👎 Not Helpful

                        @endif

                    </td>

                    <td>
                        {{ $log->feedback }}
                    </td>

                    <td>
                        {{ $log->created_at }}
                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

        {{ $logs->links() }}

    </div>

@endsection
