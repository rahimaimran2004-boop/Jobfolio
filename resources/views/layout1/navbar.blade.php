<nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
            <a href="index.html" class="navbar-brand d-flex align-items-center text-center py-0 px-4 px-lg-5">
                <h1 class="m-0 text-primary">JobEntry</h1>
            </a>
            <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0">
                    <a href="{{'main'}}" class="nav-item nav-link active">Home</a>
                    <a href="{{'about'}}" class="nav-item nav-link">About</a>
                    @if(Auth::user()->role == 1 || Auth::user()->role == 0)
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Seeker</a>
                        <div class="dropdown-menu rounded-0 m-0">
                            <a href="{{route('seeker.form')}}" class="dropdown-item">Seeker Form</a>
                            <a href="{{route('all')}}" class="dropdown-item">Seeker Profile</a>
                            
                        </div>
                      
                     
                    </div>
                    <a href="{{route('jobs.index')}}" class="nav-item nav-link">Apply Now</a>   @endif
                    @if(Auth::user()->role == 2 || Auth::user()->role == 0)
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Company</a>
                        <div class="dropdown-menu rounded-0 m-0">
                            <a href="{{route('company.form')}}" class="dropdown-item">Company Form</a>
                            <a href="{{route('company.view')}}" class="dropdown-item">Company View</a>
                            <a href="{{route('company.store')}}" class="dropdown-item">Seeker Profile</a>
                        </div>
                    </div>
                    @endif
                    <a href="{{route('show.applicants')}}" class="nav-item nav-link">Application</a>
                </div>
                <a href="" class="btn btn-primary rounded-0 py-4 px-lg-5 d-none d-lg-block">Login<i class="fa fa-arrow-right ms-3"></i></a>
            </div>
        </nav>