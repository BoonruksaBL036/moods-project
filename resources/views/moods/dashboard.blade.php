@extends('layouts.app')
@section('content')
@php
$moodColors=['good'=>'#4CAF50','sad'=>'#2196F3','stressed'=>'#FF9800','excited'=>'#9C27B0'];
$moodLabels=['ดี','เศร้า','เครียด','ตื่นเต้น'];
$moodCounts=[auth()->user()->moods()->where('mood_type','good')->count(),auth()->user()->moods()->where('mood_type','sad')->count(),auth()->user()->moods()->where('mood_type','stressed')->count(),auth()->user()->moods()->where('mood_type','excited')->count()];
@endphp
<div class="container mx-auto">
<h1 class="text-2xl font-bold mb-4">Dashboard อารมณ์ของคุณ</h1>
<canvas id="moodChart" width="400" height="200"></canvas>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('moodChart').getContext('2d');
const moodChart = new Chart(ctx, {
    type: 'bar',
    data: { labels: @json($moodLabels), datasets: [{ label: 'จำนวนครั้งแต่ละอารมณ์', data: @json($moodCounts), backgroundColor: ['#4CAF50','#2196F3','#FF9800','#9C27B0'] }] },
    options: { scales: { y: { beginAtZero:true } } }
});
</script>
@endsection