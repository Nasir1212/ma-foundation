@extends('layouts.admin')
@section('title', 'Admin Dashboard - M&A Foundation')
@section('page-title', 'Dashboard')
@section('content')
<div class="container-fluid p-4">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Welcome to the Admin Dashboard</h2>
        </div>
    </div>
    <div class="row">
        <div class="col-12">

<div class="p-4"> 
    <div class="row g-3 mb-4"> 
        <div class="col-md-3"> <div class="card p-3"> <h6>Total Donations</h6> <h4>৳ 120,000</h4> </div> </div> <div class="col-md-3"> <div class="card p-3"> <h6>Active Campaigns</h6> <h4>8</h4> </div> </div> <div class="col-md-3"> <div class="card p-3"> <h6>Registered Users</h6> <h4>350</h4> </div> </div> <div class="col-md-3"> <div class="card p-3"> <h6>Pending Requests</h6> <h4>12</h4> </div> </div> </div> 
        <!-- Table Example --> <div class="card p-3"> <h6>Recent Donations</h6> <table class="table table-hover mt-3"> <thead> <tr> <th>#</th> <th>Donor Name</th> <th>Amount</th> <th>Campaign</th> <th>Date</th> </tr> </thead> <tbody> <tr> <td>1</td> <td>Ali Hasan</td> <td>৳ 5,000</td> <td>Education Fund</td> <td>01 Jan 2026</td> </tr> <tr> <td>2</td> <td>Fatima Akter</td> <td>৳ 2,500</td> <td>Medical Aid</td> <td>31 Dec 2025</td> </tr> </tbody> </table> </div> </div> </div> </div> </div>
@endsection