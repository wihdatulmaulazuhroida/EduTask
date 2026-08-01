<div class="bg-dark text-white d-flex flex-column position-fixed shadow"
     style="width:280px;height:100vh;top:0;left:0;overflow-y:auto;">

    <div class="p-4">

        <h2 class="fw-bold mb-0">

            <i class="bi bi-mortarboard-fill text-primary me-2"></i>

            EduTask

        </h2>

        <small class="text-secondary">

            Teacher Panel

        </small>

    </div>

    <hr class="border-secondary my-0">

    <div class="p-3 flex-grow-1">

        <div class="text-secondary text-uppercase small mb-2">

            Dashboard

        </div>

        <a href="{{ route('guru.dashboard') }}"
           class="btn w-100 text-start mb-2 {{ request()->routeIs('guru.dashboard') ? 'btn-primary' : 'btn-dark' }}">

            <i class="bi bi-speedometer2 me-2"></i>

            Dashboard

        </a>

        <div class="text-secondary text-uppercase small mt-4 mb-2">

            Akademik

        </div>

        <a href="{{ route('tugas.index') }}"
           class="btn w-100 text-start mb-2 {{ request()->routeIs('tugas.*') || request()->routeIs('guru.soal.*') ? 'btn-primary' : 'btn-dark' }}">

            <i class="bi bi-journal-bookmark me-2"></i>

            Kelola Tugas

        </a>

        <a href="{{ route('guru.pengumpulan.semua') }}"
           class="btn w-100 text-start mb-2 {{ request()->routeIs('guru.pengumpulan.*') ? 'btn-primary' : 'btn-dark' }}">

            <i class="bi bi-upload me-2"></i>

            Pengumpulan

        </a>

        <a href="{{ route('guru.penilaian.index') }}"
           class="btn w-100 text-start mb-2 {{ request()->routeIs('guru.penilaian.*') ? 'btn-primary' : 'btn-dark' }}">

            <i class="bi bi-award me-2"></i>

            Penilaian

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