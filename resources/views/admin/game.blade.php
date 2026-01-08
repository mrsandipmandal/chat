@extends('admin.template')

@section('main_body')
    <div class="col-xl">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $page_title }}</h5>
                <small class="text-body float-end">Default label</small>
            </div>
            <div class="card-body">

                <!-- Pills -->
                <div class="row g-6">
                    <div class="col-xl-12">
                        <div class="nav-align-top">
                            <ul class="nav nav-pills mb-4 nav-fill" role="tablist">
                                <li class="nav-item mb-1 mb-sm-0">
                                    <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                                        data-bs-target="#navs-pills-justified-home"
                                        aria-controls="navs-pills-justified-home" aria-selected="true">
                                        <span class="d-none d-sm-inline-flex align-items-center">
                                            <i class="icon-base ri ri-home-smile-line icon-sm me-1_5"></i>Organization
                                        </span>
                                        <i class="icon-base ri ri-home-smile-line icon-sm d-sm-none"></i>
                                    </button>
                                </li>
                                <li class="nav-item mb-1 mb-sm-0">
                                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                        data-bs-target="#navs-pills-justified-profile"
                                        aria-controls="navs-pills-justified-profile" aria-selected="false">
                                        <span class="d-none d-sm-inline-flex align-items-center"><i
                                                class="icon-base ri ri-user-3-line icon-sm me-1_5"></i>Academic
                                            Session</span>
                                        <i class="icon-base ri ri-user-3-line icon-sm d-sm-none"></i>
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                        data-bs-target="#navs-pills-justified-messages"
                                        aria-controls="navs-pills-justified-messages" aria-selected="false">
                                        <span class="d-none d-sm-inline-flex align-items-center"><i
                                                class="icon-base ri ri-message-2-line icon-sm me-1_5"></i>Organization
                                            Type</span>
                                        <i class="icon-base ri ri-message-2-line icon-sm d-sm-none"></i>
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                        data-bs-target="#navs-pills-justified-messages"
                                        aria-controls="navs-pills-justified-messages" aria-selected="false">
                                        <span class="d-none d-sm-inline-flex align-items-center"><i
                                                class="icon-base ri ri-message-2-line icon-sm me-1_5"></i>Criterion</span>
                                        <i class="icon-base ri ri-message-2-line icon-sm d-sm-none"></i>
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                        data-bs-target="#navs-pills-justified-messages"
                                        aria-controls="navs-pills-justified-messages" aria-selected="false">
                                        <span class="d-none d-sm-inline-flex align-items-center"><i
                                                class="icon-base ri ri-message-2-line icon-sm me-1_5"></i>Metric</span>
                                        <i class="icon-base ri ri-message-2-line icon-sm d-sm-none"></i>
                                    </button>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">

                                    <form action="{{ url('/game-entry') }}" method="post" autocomplete="off" enctype="multipart/form-data">
                                        @csrf

                                        <div class="col-md-12">
                                            <div class="d-flex mt-2 gap-4">
                                                <div class="form-floating form-floating-outline w-px-250">
                                                    <input type="text" class="form-control" id="newsletter-1"
                                                        placeholder="Enter Organization Name">
                                                    <label for="newsletter-1">Organization Name</label>
                                                </div>
                                                <button type="submit"
                                                    class="btn btn-primary waves-effect waves-light">Submit</button>
                                            </div>
                                        </div>

                                    </form>

                                </div>
                                <div class="tab-pane fade" id="navs-pills-justified-profile" role="tabpanel">
                                    <p>
                                        Donut dragée jelly pie halvah. Danish gingerbread bonbon cookie wafer candy oat cake
                                        ice
                                        cream. Gummies halvah tootsie roll muffin biscuit icing dessert gingerbread. Pastry
                                        ice cream
                                        cheesecake fruitcake.
                                    </p>
                                    <p class="mb-0">
                                        Jelly-o jelly beans icing pastry cake cake lemon drops. Muffin muffin pie tiramisu
                                        halvah
                                        cotton candy liquorice caramels.
                                    </p>
                                </div>
                                <div class="tab-pane fade" id="navs-pills-justified-messages" role="tabpanel">
                                    <p>
                                        Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon
                                        gummies
                                        cupcake gummi bears cake chocolate.
                                    </p>
                                    <p class="mb-0">
                                        Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie
                                        cake. Sweet
                                        roll icing sesame snaps caramels danish toffee. Brownie biscuit dessert dessert.
                                        Pudding jelly
                                        jelly-o tart brownie jelly.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Pills -->

            </div>
        </div>
    </div>
@endsection

@section('script_div')
    <script src="{{ asset('assets/js/form-wizard-numbered.js') }}"></script>
    @if (session()->has('game_entry_typ') && session()->has('game_entry_message'))
        <script>
            Swal.fire({
                position: 'center',
                icon: '{{ session('game_entry_typ') }}',
                title: '{{ session('game_entry_message') }}',
                showConfirmButton: false,
                timer: 2500
            })
        </script>
    @endif
@endsection
