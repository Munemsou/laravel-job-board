<div>
    <h1>Job Listings</h1>
    <h2>{{ $name }}</h2>
   <div>
       <ul>
           @foreach ($jobs as $job)
               <li>{{ $job['title'] }} at {{ $job['company'] }}</li>
           @endforeach
       </ul>
</div>