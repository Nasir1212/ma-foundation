@extends('layouts.app')
@section('title', 'FAQ - M&A Foundation')
@push('css')

<style>

/* Hero */
.faq-hero {
  background: linear-gradient(var(--light-lime), var(--soft-green)),
    url('https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1600&q=80')
    center/cover fixed no-repeat;
  padding: 100px 0;

}

/* Search box */
.faq-search input {
  padding: 14px;
  font-size: 1.05rem;
}

/* Accordion */
.accordion-button {
  font-weight: 600;
}
.accordion-button:not(.collapsed) {
  background:#0f9d58;
  color:#fff;
}
.accordion-button:not(.collapsed)::after {
  filter: brightness(0) invert(1);
}

/* CTA box */
.faq-cta {
  background:#0f9d58;
  border-radius: 14px;
}

@media (max-width: 575.98px) {

   .faq-cta h3{
font-size: 20px
  }

  .faq-cta p{
    font-size: 12px;
  }
 }
</style>
@endpush
@section('content')

<!-- HERO -->
<section class="hero faq-hero text-white text-center mt-5"> 
  <div class="container fade-in">
    <h1 class="fw-bold mb-3 _text_light">Frequently Asked Questions</h1>
    <p class="lead col-lg-8 mx-auto  _text_light text-center">
      Find answers about donations, transparency, fund usage, and how we support communities.
    </p>
  </div>
</section>



<!-- FAQ CONTENT -->
<section class="py-5">
  <div class="container fade-in">

    <!-- Search -->
    <div class="faq-search mb-4">
      <input type="text" id="faqSearch" class="form-control"
        placeholder="Search your question...">
    </div>

    <!-- Accordion -->
    <div class="accordion" id="faqAccordion">

      <!-- Item 1 -->
      <div class="accordion-item faq-item">
        <h2 class="accordion-header">
          <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">
            How are donations used?
          </button>
        </h2>
        <div id="faq1" class="accordion-collapse collapse show">
          <div class="accordion-body">
            Donations are used directly for humanitarian programs such as
            food distribution, medical aid, shelter support, and emergency relief.
          </div>
        </div>
      </div>

      <!-- Item 2 -->
      <div class="accordion-item faq-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
            Is my donation transparent and traceable?
          </button>
        </h2>
        <div id="faq2" class="accordion-collapse collapse">
          <div class="accordion-body">
            Yes. We ensure full transparency through regular reports, updates,
            and verified distribution records.
          </div>
        </div>
      </div>

      <!-- Item 3 -->
      <div class="accordion-item faq-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
            Can I donate for a specific cause?
          </button>
        </h2>
        <div id="faq3" class="accordion-collapse collapse">
          <div class="accordion-body">
            Absolutely. You can choose specific causes like flood relief,
            medical assistance, education, or general charity.
          </div>
        </div>
      </div>

      <!-- Item 4 -->
      <div class="accordion-item faq-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
            How can beneficiaries apply for assistance?
          </button>
        </h2>
        <div id="faq4" class="accordion-collapse collapse">
          <div class="accordion-body">
            Beneficiaries can apply through our Appeal Application page
            by submitting valid information and supporting documents.
          </div>
        </div>
      </div>

      <!-- Item 5 -->
      <div class="accordion-item faq-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
            How can I contact your foundation?
          </button>
        </h2>
        <div id="faq5" class="accordion-collapse collapse">
          <div class="accordion-body">
            You can contact us via our Contact Us page, email, or phone.
            We usually respond within 24–48 hours.
          </div>
        </div>
      </div>

    </div>

    <!-- CTA -->
    <div class="faq-cta text-white text-center mt-5 p-5 fade-in">
      <h3 class="fw-bold mb-3">Still have questions?</h3>
      <p class="mb-4">
        Reach out to us or support our mission by making a donation today.
      </p>
      <a href="{{ route('donation') }}" class="btn btn-light btn-sm me-2 mb-2">Donate Now</a>
      <a href="{{ route('contact-us') }}" class="btn btn-outline-light btn-sm mb-2">Contact Us</a>
    </div>

  </div>
</section>
    @endsection 


<!-- Search Script -->
@push('js')
<script>
document.getElementById('faqSearch').addEventListener('keyup', function () {
  const value = this.value.toLowerCase();
  document.querySelectorAll('.faq-item').forEach(item => {
    item.style.display = item.innerText.toLowerCase().includes(value)
      ? ''
      : 'none';
  });
});
</script>

@endpush