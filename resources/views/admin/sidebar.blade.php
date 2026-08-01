<div class="bg-dark text-white d-flex flex-column position-fixed shadow"
     style="width:280px; height:100vh; top:0; left:0; overflow-y:auto;">

    <div class="p-4">

        <h2 class="fw-bold mb-0">

            <i class="bi bi-shield-lock-fill text-primary me-2"></i>

            EduTask

        </h2>

        <small class="text-secondary">

            Admin Panel

        </small>

    </div>

    <hr class="border-secondary my-0">

    <div class="p-3 flex-grow-1">

        <div class="text-secondary text-uppercase small mb-2">

            Dashboard

        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="btn w-100 text-start mb-2 sidebar-link {{ request()->routeIs('admin.dashboard') ? 'btn-primary' : 'btn-dark' }}">

            <i class="bi bi-speedometer2 me-2"></i>

            Dashboard

        </a>


        <div class="text-secondary text-uppercase small mt-4 mb-2">

            Kelola User

        </div>

        <a href="{{ route('admin.siswa') }}"
           class="btn w-100 text-start mb-2 sidebar-link {{ request()->routeIs('admin.siswa*') ? 'btn-primary' : 'btn-dark' }}">

            <i class="bi bi-people me-2"></i>

            Siswa

        </a>

        <a href="{{ route('admin.guru') }}"
           class="btn w-100 text-start mb-2 sidebar-link {{ request()->routeIs('admin.guru*') ? 'btn-primary' : 'btn-dark' }}">

            <i class="bi bi-person-badge me-2"></i>

            Guru

        </a>

    </div>

    <div class="border-top border-secondary p-3">

        <small class="text-secondary">

            Login sebagai

        </small>

        <div class="fw-semibold mb-3">

            {{ auth()->user()->name }}

        </div>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button class="btn btn-danger w-100">

                <i class="bi bi-box-arrow-right me-2"></i>

                Logout

            </button>

        </form>

    </div>

</div>