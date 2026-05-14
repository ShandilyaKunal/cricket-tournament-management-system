<!DOCTYPE html>
<html>
<head>
<title>Scorecard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

<h3>{{ $match->team1->name }} vs {{ $match->team2->name }}</h3>

<table class="table table-bordered text-center">
<thead class="table-dark">
<tr>
<th>Ball</th>
<th>Runs</th>
<th>Wicket</th>
<th>Comment</th>
</tr>
</thead>

<tbody>
@foreach($balls as $i=>$b)
<tr>
<td>{{ $i+1 }}</td>
<td>{{ $b->runs }}</td>
<td>{{ $b->is_wicket?'Yes':'No' }}</td>
<td>{{ $b->commentary }}</td>
</tr>
@endforeach
</tbody>

</table>

</div>

</body>
</html>