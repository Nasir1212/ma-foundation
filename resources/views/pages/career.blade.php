@extends('layouts.app')
@section('title', 'Careers - M&A Foundation')

@section('content')
<div class="container-fluid my-5">

  <!-- Header Section -->
  <div class="hero text-white text-center p-5 rounded mb-5">
    <h1 class="display-4 fw-bold">Join M&A Foundation</h1>
    <p class="lead text-white text-center">Be part of our mission to serve communities and make a real difference!</p>
  </div>

  <!-- Open Positions -->
  <h3 class="mb-4">Open Positions</h3>
  <div class="row g-4">

    {{-- <div class="col-md-6">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Program Coordinator</h5>
          <p class="card-text"><strong>Location:</strong> Dhaka, Bangladesh</p>
          <p class="card-text"><strong>Experience:</strong> 2+ years in NGO sector</p>
          <p class="card-text">Coordinate and manage projects, work with volunteers, and ensure program success.</p>
          <button class="btn btn-success w-100" onclick="handleForm()">Apply Now</button>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Fundraising Manager</h5>
          <p class="card-text"><strong>Location:</strong> Dhaka, Bangladesh</p>
          <p class="card-text"><strong>Experience:</strong> 3+ years in fundraising</p>
          <p class="card-text">Develop fundraising strategies, manage donor relations, and increase contributions.</p>
          <button class="btn btn-success w-100" onclick="handleForm()">Apply Now</button>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Volunteer Coordinator</h5>
          <p class="card-text"><strong>Location:</strong> Remote/Onsite</p>
          <p class="card-text"><strong>Experience:</strong> 1+ year</p>
          <p class="card-text">Recruit and manage volunteers for community programs and events.</p>
          <button class="btn btn-success w-100" onclick="handleForm()">Apply Now</button>
        </div>
      </div>
    </div> --}}

    @foreach($careers as $job)
<div class="col-md-6">
  <div class="card h-100 shadow-sm">
    <div class="card-body">
      <h5>{{ $job->title }}</h5>
      <p><strong>Location:</strong> {{ $job->location }}</p>
      <p><strong>Experience:</strong> {{ $job->experience }}</p>
      <p>{{ $job->description }}</p>

      <button class="btn btn-success w-100"
        onclick="handleForm('{{ $job->id }}','{{$job->title}}')"
         data-bs-toggle="modal"
        data-bs-target="#registerModal"
       
        >
        Apply Now
      </button>
    </div>
  </div>
</div>
@endforeach

  </div>

  <!-- Application Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title">Submit Your Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form action="{{route('career.apply')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="first_name"
                                   placeholder="First Name *" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="last_name"
                                   placeholder="Last Name *" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <input type="email" class="form-control" name="email"
                               placeholder="Email *" required>
                    </div>

                    <div class="mb-3">
                        <input type="text" class="form-control" name="phone"
                               placeholder="Phone Number *" required>
                    </div>

                    <div class="mb-3">
                        <input type="text" class="form-control" name="position"
                               id="positionInput"

                               placeholder="Position you are applying for *" required readonly>
                    </div>

                    <input type="hidden" name="job_id" id="jobIdInput">

                    <div class="mb-3">
                        <input type="file" class="form-control" name="resume"
                               accept=".pdf,.doc,.docx" required >
                               <p class="text-muted " style="font-size: 12px">Upload your CV (pdf , doc, docx)</p>
                    </div>

                    <div class="mb-3">
                        <textarea class="form-control" name="cover_letter"
                                  rows="4"
                                  placeholder="Cover Letter (optional)"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Submit Application
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>


</div>
@endsection

@push('js')
<script>
 function handleForm(jobId, jobTitle) {
    // set hidden job id
    document.getElementById('jobIdInput').value = jobId;

    // set position title
    document.getElementById('positionInput').value = jobTitle;
}
</script>
@endpush
