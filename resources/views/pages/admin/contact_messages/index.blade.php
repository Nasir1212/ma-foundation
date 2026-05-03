@extends('layouts.admin')

@section('content')
<h2>Contact Messages</h2>



<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Sent At</th>
        </tr>
    </thead>
    <tbody>
        @php 
        $i =0;
        @endphp
        @foreach($messages as $msg)
            <tr>
                <td>{{ ++ $i }}</td>
                <td>{{ $msg->name }}</td>
                <td>{{ $msg->email }}</td>
                <td>{{ $msg->subject }}</td>
                <td>{{ $msg->message }}</td>
                <td>{{ $msg->created_at->format('d M Y H:i') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
