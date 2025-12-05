@extends('layouts.admin')

@section('content')
<div class="flex">

    {{-- Main Content --}}
    <div class="flex-1 p-6 bg-gray-100 min-h-screen">

        <h1 class="text-4xl font-bold mb-8 text-gray-800">Dashboard</h1>

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $kpis = [
                    ['title'=>'Destinations','count'=>$destCount,'color'=>'blue','icon'=>'place','progress'=>$destProgress??0],
                    ['title'=>'Blogs','count'=>$blogCount,'color'=>'green','icon'=>'article','progress'=>$blogProgress??0],
                    ['title'=>'Users','count'=>$userCount,'color'=>'yellow','icon'=>'people','progress'=>$usersGrowth??0],
                    ['title'=>'Hotels','count'=>$hotelCount,'color'=>'purple','icon'=>'hotel','progress'=>$hotelProgress??0],
                    ['title'=>'Categories','count'=>$categoryCount,'color'=>'red','icon'=>'category','progress'=>$categoryProgress??0],
                    ['title'=>'Testimonials','count'=>$testimonialCount,'color'=>'indigo','icon'=>'chat','progress'=>$testimonialProgress??0],
                ];
            @endphp

            @foreach($kpis as $kpi)
            <div class="bg-white shadow-md rounded-lg p-6 flex flex-col transition transform hover:-translate-y-1 hover:shadow-xl">
                <div class="flex items-center mb-4">
                    <div class="bg-{{ $kpi['color'] }}-500 p-3 rounded-full text-white mr-4">
                        <span class="material-icons">{{ $kpi['icon'] }}</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-700">{{ $kpi['title'] }}</h2>
                        <p class="text-3xl font-bold mt-1 text-gray-900">{{ $kpi['count'] }}</p>
                    </div>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3 mt-2">
                    <div class="h-3 rounded-full bg-{{ $kpi['color'] }}-500" style="width: {{ $kpi['progress'] }}%"></div>
                </div>
                <p class="text-sm text-gray-500 mt-1">{{ $kpi['progress'] }}% target achieved</p>
            </div>
            @endforeach
        </div>

        {{-- Charts Section --}}
        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded shadow">
                <h3 class="font-semibold text-gray-700 mb-4">Destinations Added Per Month</h3>
                <canvas id="destinationsChart" height="150"></canvas>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <h3 class="font-semibold text-gray-700 mb-4">Blogs Created Per Month</h3>
                <canvas id="blogsChart" height="150"></canvas>
            </div>
        </div>

        {{-- Recent Users Table --}}
        <div class="mt-10">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Recent Users</h2>
            <div class="overflow-x-auto bg-white shadow-md rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Name</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Email</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Role</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Joined</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($latestUsers as $user)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $user->role }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- Chart.js Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const destData = {
        labels: [@foreach(range(1,12) as $m) "{{ date('F', mktime(0,0,0,$m,1)) }}", @endforeach],
        datasets: [{
            label: 'Destinations',
            data: [@for($i=1;$i<=12;$i++) {{ $destinationsPerMonth[$i] ?? 0 }}, @endfor],
            backgroundColor: 'rgba(59, 130, 246, 0.5)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 1
        }]
    };

    const blogsData = {
        labels: [@foreach(range(1,12) as $m) "{{ date('F', mktime(0,0,0,$m,1)) }}", @endforeach],
        datasets: [{
            label: 'Blogs',
            data: [@for($i=1;$i<=12;$i++) {{ $blogsPerMonth[$i] ?? 0 }}, @endfor],
            backgroundColor: 'rgba(16, 185, 129, 0.5)',
            borderColor: 'rgba(16, 185, 129, 1)',
            borderWidth: 1
        }]
    };

    new Chart(document.getElementById('destinationsChart'), { type:'bar', data: destData, options: { responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }});
    new Chart(document.getElementById('blogsChart'), { type:'bar', data: blogsData, options: { responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }});
</script>
@endsection
