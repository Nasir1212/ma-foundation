@extends('layouts.app')
@section('title', 'Donation - M&A Foundation')
@push('css')
<style>
  body {
    background: #f3f3f3;
  }

  .donation-wrapper {
    display: flex;
    min-height: 80vh;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }

  .donation-form {
    flex: 1;
    padding: 30px;
  }

  .donation-bg {
    flex: 1;
    background: url('https://media.istockphoto.com/id/1353332258/photo/donation-concept-the-volunteer-giving-a-donate-box-to-the-recipient-standing-against-the-wall.webp?a=1&b=1&s=612x612&w=0&k=20&c=cB-hDQ9-5V4omGUOwOAuF3fZIv7IorXsf702CIxeT1g=') fixed no-repeat center center;
    background-size: cover;
  }

  .toggle-btn.active {
    background: #198754;
    color: #fff;
  }
  .amount-btn.active {
    background: #198754;
    color: #fff;
    border-color: #198754;
  }

/* 
  @media (max-width: 992px) {
    .donation-wrapper {
      flex-direction: column;
    }
    .donation-bg {
      height: 200px;
    }
  } */

  @media (min-width: 700px) {
   .donation-form {
    margin-left: 30px !important;
    margin-bottom: 10px;
}
  }

  .payment-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
  gap: 15px;
}

.payment-btn {
  border: 1px solid #ddd;
  background: #fff;
  padding: 12px;
  border-radius: 10px;
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  transition: all 0.3s ease;
}

.payment-btn img {
  height: 28px;
}

.payment-btn:hover {
  border-color: #198754;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  transform: translateY(-2px);
}
.btn_active{
   border-color: #198754;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  transform: translateY(-2px);
}
</style>
@endpush
@section('content')

<div class="container-fluid p-0 mb-5">
    <!-- PAGE HEADER -->
    <section class=" text-white text-center fade-in"
     style="background:linear-gradient(rgba(16, 16, 16, 0.29), rgba(15, 157, 88, 0.43)), url(https://images.unsplash.com/photo-1526256262350-7da7584cf5eb) center / cover fixed no-repeat; padding:120px 0;">
      <div class="container">
        <h1 class="fw-bold _text_light">Make a Donation</h1>
        <p class="lead col-lg-8 mx-auto _text_light text-center">
          Your generous support helps us continue our mission to alleviate poverty and provide essential services to those in need.
        </p>
      </div>
    </section>

  <div class=" mt-5 fade-in donation-bg">
<div class="row ">
  
    <!-- Form Section -->
    <div class="donation-form mt-4 col-lg-7 mx-auto bg-white shadow-sm rounded">
      <form action="{{route('pay')}}" method="get">
      <h4 class="text-center mb-4">
        Thank you for helping us better serve our neighbors!
      </h4>
@csrf
      <!-- One-time / Recurring -->
      <div class="mb-3">
        <div class="btn-group w-100">
          <button type="button" class="btn btn-outline-success toggle-btn active" data-type="one">One-time</button>
          <button type="button" class="btn btn-outline-success toggle-btn" data-type="recurring">Recurring</button>
        </div>

        <select id="recurringSelect" name="recurringSelect" class="form-select mt-2 d-none" >
          <option value="">Select Frequency</option>
          <option>Monthly</option>
          <option>Quarterly</option>
          <option>Yearly</option>
        </select>
      </div>

      <!-- Currency -->
      <div class="mb-3">
        <label class="form-label">Currency</label>
        <select id="currency" name="currency" class="form-select" required>
          <option @if(request('currency') == 'USD') selected @endif value="USD">USD ($)</option>
          <option @if(request('currency') == 'BDT') selected @endif value="BDT">BDT (৳)</option>
          <option @if(request('currency') == 'EUR') selected @endif value="EUR">EUR (€)</option>
        </select>
      </div>

      <!-- Amount -->
      <div class="mb-3">
        <div class="d-flex flex-wrap gap-2">
          <button type="button" class="btn btn-outline-secondary amount-btn active" data-value="50">50</button>
          <button type="button" class="btn btn-outline-secondary amount-btn" data-value="100">100</button>
          <button type="button" class="btn btn-outline-secondary amount-btn" data-value="250">250</button>
          <button type="button" class="btn btn-outline-secondary amount-btn" data-value="500">500</button>
          <button type="button" class="btn btn-outline-secondary amount-btn" data-value="1000">1000</button>
          <button type="button" class="btn btn-outline-secondary amount-btn" data-value="other">Other</button>
        </div>

        <input type="hidden" id="customAmount" value="50" name="amount" class="form-control mt-2 "
               placeholder="Enter custom amount" min="1" required>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" name="is_anonymous" type="checkbox" >
        <label class="form-check-label">Make this gift anonymous</label>
      </div>

      <textarea name="instructions" class="form-control mb-4" placeholder="Enter gift instructions or comments (optional)"></textarea>

      <!-- Donor Info -->
      <h5>Your Information</h5>

      <div class="row g-2">
        <div class="col-md-6">
          <input class="form-control" name="fname" placeholder="First Name *" required>
        </div>
        <div class="col-md-6">
          <input class="form-control" name="lname" placeholder="Last Name *" required>
        </div>
      </div>

      <input class="form-control mt-2" name="email" placeholder="Email *" required>
      <div class="form-check my-2">
        <input class="form-check-input" type="checkbox">
        <label class="form-check-label"> Keep me informed about M&A Foundation  </label>
      </div>

      <input class="form-control mb-2" name="address" placeholder="Address *" required>

      <div class="row g-2">
        <div class="col-md-6">
          <input class="form-control" name="city" placeholder="City *" required>
        </div>
        <div class="col-md-6">
          <input class="form-control" name="state" placeholder="State *" required>
        </div>
      </div>

      <div class="row g-2 mt-2">
        <div class="col-md-6">
          <input class="form-control" name="zip" placeholder="Zip *" required>
        </div>
        <div class="col-md-6">
          <input class="form-control" name="country" placeholder="Country *" required>
        </div>
      </div>
      <div class="row g-2 mt-2">
        <div class="col-md-6">
            <input class="form-control mt-2" name="phone" placeholder="Phone Number"  required>
        </div>
        <div class="col-md-6">
            <!-- DONATION PURPOSE -->
        
         
          <select class="form-select  mt-2" name="purpose" required >
            <option value=" " selected disabled>Select donation purpose</option>
           @foreach($purposes as $purpose)
            <option @if(request('purpose') == $purpose->id) selected @endif value="{{ $purpose->id }}">
                {{ $purpose->purpose_name }}
            </option>
          @endforeach
          </select>
      
        </div>
      </div>



   

      <input type="hidden" name="method" id="method_name" >

      <!-- Payment -->
      <div class="mt-4">
        <h5 id="donationLabel">$50.00 donation</h5>
        <!-- International Payment -->
  <div id="intlPayments" class="payment-grid mt-3">
    <button type="button" onclick="select_method('paypal',this)" class="payment-btn paypal " >
      <img src="https://img.icons8.com/color/48/paypal.png"/>
      PayPal
    </button>

    <button type="button" onclick="select_method('stripe',this)" class="payment-btn stripe">
      <img src="https://img.icons8.com/?size=40&id=41932&format=png"/>
      Stripe
    </button>

    <button type="button" onclick="select_method('venmo',this)" class="payment-btn venmo">
      <img src="https://img.icons8.com/?size=80&id=iJIbu0YIn6lA&format=png"/>
      Venmo
    </button>

    <button type="button" onclick="select_method('zelle',this)" class="payment-btn zelle">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQLKBgb1QLzQSJ85dREzqOfjI4X-_aCOUTfEA&s" style="width: 50px; height:50px"/>
      Zelle
  </div>

  <!-- Bangladesh Payment -->
  <div id="bdPayments" class="payment-grid mt-3 d-none">
    <button type="button" class="payment-btn bkash" onclick="select_method('bkash',this)" >
      <img style="width: 50px;height:50px" src="https://static.vecteezy.com/system/resources/previews/039/340/798/non_2x/bkash-logo-free-vector.jpg"/>
      bKash
    </button>

    <button type="button" class="payment-btn nagad" onclick="select_method('nagad',this)">
      <img style="width: 50px;height:50px" src="https://static.vecteezy.com/system/resources/previews/068/973/792/non_2x/nagad-logo-horizontal-mobile-banking-app-icon-on-transparent-background-free-png.png"/>
      Nagad
    </button>

    <button type="button" class="payment-btn rocket" onclick="select_method('rocket',this)">
      <img style="width: 50px;height:50px" src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/45/Rocket_mobile_banking_logo.svg/250px-Rocket_mobile_banking_logo.svg.png"/>
      Rocket
    </button>

    <button type="button" class="payment-btn bank" onclick="select_method('bank',this)">
      <img style="width: 50px;height:50px" src="https://static.vecteezy.com/system/resources/previews/062/013/779/non_2x/minimalist-logo-design-representing-a-contemporary-banking-institution-showcasing-modernity-and-financial-services-in-a-circular-format-with-blue-hues-reflecting-trust-and-security-free-vector.jpg"/>
      Bank
    </button>

  </div>
 <br>

 <div class="container-fluid mt-2 bank_list"  style="display: none" >
    <div class="row justify-content-center">
        <div class="col-lg-8  mx-auto">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-bank me-2"></i>Bank Account Details
                    </h5>
                </div>
                
                <div class="card-body p-4">
                    <p class="text-muted mb-4">Please use the following details for your bank transfer.</p>
                    
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary font-weight-bold">Account Name</span>
                            <span class="fw-bold">MD. SHAMIM RAHMAN</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary font-weight-bold">Bank Name</span>
                            <span class="fw-bold"> Agrani Bank Limited </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary font-weight-bold">Account Number</span>
                            <div class="d-flex align-items-center">
                                <span class="fw-bold text-primary me-2" id="accNo">0200015664536</span>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="copyToClipboard('0200015664536')" title="Copy Account Number">
                                    <i class="bi bi-clipboard"></i> Copy
                                </button>
                            </div>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary font-weight-bold">Routing Number</span>
                            <span class="fw-bold"> 010156731 </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary font-weight-bold">SWIFT/BIC</span>
                            <span class="fw-bold">AGBKBDDH007</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary font-weight-bold">Branch</span>
                            <span class="fw-bold">Sadarghat</span>
                        </li>
                    </ul>
                </div>

                <div class="card-footer bg-light py-3 text-center">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>Please share the transaction receipt after payment.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt-2 venmo_details" style="display: none">
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body text-center p-4">
            <h5 class="text-primary fw-bold mb-3">Venmo Information</h5>
            <div class="p-1 bg-white rounded shadow-sm d-inline-block">
                <img src="https://api.qrserver.com/v1/create-qr-code/?data=https://venmo.com/code?user_id=2794062486700032879&created=1768165861&amp;size=250x200" width="200" alt="Venmo QR">
                <h4 class="mt-2 mb-0 text-dark">@Moinuddin-Sarker</h4>
            </div>
            <p class="mt-3 text-muted small">Scan the QR code or search by username to pay.</p>
            <a href="https://venmo.com/code?user_id=2794062486700032879" 
           target="_blank" 
           class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
           <i class="bi bi-vimeo me-2"></i> Open in Venmo App
        </a>
        </div>
    </div>
</div>

<div class="container-fluid mt-2 zelle_details" style="display: none">
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body text-center p-4">
            <h5 style="color: #6d1ed1;" class="fw-bold mb-3">Zelle® Information</h5>
            <div class="p-3 bg-white rounded shadow-sm border">
                <p class="mb-1 text-muted">Registered Email / Phone:</p>
                <h4 class="fw-bold text-dark">mafoundation@gmail.com</h4>
            </div>
            <p class="mt-3 text-muted small">No extra fees. Instant transfer via your banking app.</p>
        </div>
    </div>
</div>
<div class="container-fluid mt-2 bkash_details" style="display: none">
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body text-center p-4">
            <h5 style="color: #6d1ed1;" class="fw-bold mb-3">Bkash Information</h5>
            <div class="p-3 bg-white rounded shadow-sm border">
                <p class="mb-1 text-muted"> Acount type</p>
                <h4 class="fw-bold text-dark">Personal </h4>
            </div>
            <div class="p-3 bg-white rounded shadow-sm border">
                <p class="mb-1 text-muted"> Bkash Number</p>
                <h4 class="fw-bold text-dark">01912969081</h4>
            </div>
            <p class="mt-3 text-muted small">Please share the transaction receipt after payment.</p>
        </div>
    </div>
</div>
<br>
  <div class="d-flex justify-content-center">
        <button class="btn  btn-success w-50  text-center">NEXT</button>
  </div>
      </div>
      </form>
    </div>


       <!-- Background Image Section -->
    <div class="col-lg-5 d-none d-lg-block">
    </div>


 

  </div>
</div>
</div>

@endsection

@push('js')



<script>
    const urlParams = new URLSearchParams(window.location.search);
    const currencySelect = document.getElementById('currency');
    const amountBtns = document.querySelectorAll('.amount-btn');
    const toggleBtns = document.querySelectorAll('.toggle-btn');
    const customAmount = document.getElementById('customAmount');
    const donationLabel = document.getElementById('donationLabel');
    const recurringSelect = document.getElementById('recurringSelect');
    const intlPayments = document.getElementById('intlPayments');
    const bdPayments = document.getElementById('bdPayments');

    const usdAmountArr = [];
    let lastUsdValue = 50; 
    let currentCurrencySymbol = '$';

 
    amountBtns.forEach((button) => {
        const val = button.getAttribute('data-value');
        if(val !== 'other') usdAmountArr.push(val);
    });

    function handleCurrencyChange(selectedCurrency) {
        // পেমেন্ট মেথড শো/হাইড
        if (selectedCurrency === 'BDT') {
            currentCurrencySymbol = '৳';
            intlPayments.classList.add('d-none');
            bdPayments.classList.remove('d-none');
        } else {
            currentCurrencySymbol = selectedCurrency === 'EUR' ? '€' : '$';
            bdPayments.classList.add('d-none');
            intlPayments.classList.remove('d-none');
        }

        // ফেচ রেট
        fetch('{{ route('get_rates') }}')
            .then(response => response.json())
            .then(rates => {
                if (rates[selectedCurrency]) {
                    const rate = rates[selectedCurrency];
                    
                    // বাটনগুলোর ভ্যালু আপডেট করা
                    amountBtns.forEach((button, index) => {
                        if (button.dataset.value !== 'other') {
                            const converted = Math.round(usdAmountArr[index] * rate);
                            button.textContent = converted;
                            button.setAttribute('data-value', converted);
                        }
                    });

                    // ইউআরএল এ অ্যামাউন্ট থাকলে সেটি হ্যান্ডেল করা
                    const amountFromUrl = urlParams.get('amount');
                    if (amountFromUrl) {
                        customAmount.value = amountFromUrl;
                        updateLabel(amountFromUrl);
                        
                        // নির্দিষ্ট অ্যামাউন্ট বাটনে 'active' ক্লাস দেয়া
                        let matched = false;
                        amountBtns.forEach(btn => {
                            btn.classList.remove('active');
                            if (btn.dataset.value == amountFromUrl) {
                                btn.classList.add('active');
                                matched = true;
                                customAmount.type = 'hidden';
                            }
                        });

                        if (!matched) {
                            const otherBtn = Array.from(amountBtns).find(b => b.dataset.value === 'other');
                            if(otherBtn) {
                                otherBtn.classList.add('active');
                                customAmount.type = 'number';
                            }
                        }
                    }
                }
            })
            .catch(error => console.error('Error:', error));
    }

    function updateLabel(val) {
        donationLabel.innerText = currentCurrencySymbol + val + '.00 donation';
    }

    // ৩. ইভেন্ট লিসেনারস
    currencySelect.onchange = (e) => handleCurrencyChange(e.target.value);

    amountBtns.forEach(btn => {
        btn.onclick = () => {
            amountBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            if (btn.dataset.value === 'other') {
                customAmount.type = 'number';
                customAmount.value = '';
                donationLabel.innerText = 'Custom donation';
            } else {
                customAmount.type = 'hidden';
                customAmount.value = btn.dataset.value;
                updateLabel(btn.dataset.value);
            }
        };
    });

    toggleBtns.forEach(btn => {
        btn.onclick = () => {
            toggleBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            recurringSelect.classList.toggle('d-none', btn.dataset.type !== 'recurring');
        };
    });

    customAmount.oninput = () => {
        if (customAmount.value) updateLabel(customAmount.value);
    };

    // ৪. পেজ লোড হওয়ার সময় ইউআরএল চেক (Execution)
    window.onload = () => {
        const currencyFromUrl = urlParams.get('currency') || 'USD';
        currencySelect.value = currencyFromUrl;
        handleCurrencyChange(currencyFromUrl);

        const purposeFromUrl = urlParams.get('purpose');
        if (purposeFromUrl) {
            const purposeSelect = document.querySelector('select[name="purpose_id"]');
            if(purposeSelect) purposeSelect.value = purposeFromUrl;
        }
    };

    // ৫. পেমেন্ট মেথড সিলেক্ট
    function select_method(method, btn) {
        document.getElementById("method_name").value = method;
        document.querySelectorAll('.payment-btn').forEach(el => el.classList.remove('btn_active'));
        btn.classList.add('btn_active');

        document.querySelector('.bank_list').style.display = (method === 'bank') ? 'block' : 'none';
        document.querySelector('.venmo_details').style.display = (method === 'venmo') ? 'block' : 'none';
        document.querySelector('.zelle_details').style.display = (method === 'zelle') ? 'block' : 'none';
        document.querySelector('.bkash_details').style.display = (method === 'bkash') ? 'block' : 'none';
    }

    
</script>
@endpush

