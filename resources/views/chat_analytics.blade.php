@extends('layouts.app')

@section('title','AI Chat Analytics')

@section('content')

    <div class="container chat-analytics" >

        <h3>AI Chat Analytics</h3>

        <div class="row mb-4">

            <div class="col-md-3">
                <div class="card p-3 text-center">
                    <h2>{{ $totalQuestions }}</h2>
                    Total Questions
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-3 text-center">
                    <h2>{{ $helpful }}</h2>
                    Helpful 👍
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-3 text-center">
                    <h2>{{ $bad }}</h2>
                    Bad 👎
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-3 text-center">
                    <h2>{{ $unanswered }}</h2>
                    Unanswered ❓
                </div>
            </div>

        </div>


        <div class="row Chat-round" >

            <div class="col-md-6">
                <h5>Questions Per Day</h5>
                <canvas id="dailyChart"></canvas>
            </div>

            <div class="col-md-6">
                <h5>Helpful vs Bad</h5>
                <canvas id="ratingChart"></canvas>
            </div>

        </div>

        <br>

        <h4>Top Questions</h4>

        <table class="table table-bordered">

            <thead>
            <tr>
                <th>Question</th>
                <th>Count</th>
            </tr>
            </thead>

            <tbody>

            @foreach($topQuestions as $q)

                <tr>
                    <td>{{ $q->question }}</td>
                    <td>{{ $q->total }}</td>
                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

        const dailyLabels = @json($daily->pluck('day'));
        const dailyData = @json($daily->pluck('total'));

        new Chart(document.getElementById('dailyChart'),{
            type:'line',
            data:{
                labels:dailyLabels,
                datasets:[{
                    label:'Questions',
                    data:dailyData,
                    borderColor:'#2563eb',
                    fill:false
                }]
            }
        });


        new Chart(document.getElementById('ratingChart'),{
            type:'doughnut',
            data:{
                labels:['Helpful','Bad'],
                datasets:[{
                    data:[{{ $helpful }},{{ $bad }}],
                    backgroundColor:['#16a34a','#dc2626']
                }]
            }
        });

    </script>

@endsection
