<div class="dlabnav">
    <div class="dlabnav-scroll">
        <ul class="metismenu" id="menu">
            <li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
                    <i class="material-symbols-outlined">home</i>
                    <span class="nav-text">Home</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                </ul>
            </li>
            @if (!auth()->user()->hasRole('student'))
                <li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
                        <i class="material-symbols-outlined">school</i>
                        <span class="nav-text">Student</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('users.index', ['type' => 'students']) }}">Students</a></li>
                        <li><a href="{{ route('users.create', ['type' => 'students']) }}">Add Students</a></li>
                    </ul>

                </li>
                <li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
                        <i class="material-symbols-outlined">group</i>
                        <span class="nav-text">Lectures</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('users.index', ['type' => 'lectures']) }}">Lectures</a></li>
                        <li><a href="{{ route('users.create', ['type' => 'lectures']) }}">Add New Lectures</a></li>
                    </ul>
                </li>
                @if (!auth()->user()->hasRole('lecturer'))
                <li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
                        <i class="material-symbols-outlined">groups</i>
                        <span class="nav-text">Staff</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('users.index', ['type' => 'academic_staff']) }}">Academic Staff</a></li>
                        <li><a href="{{ route('users.index', ['type' => 'non_academic_staff']) }}">Non Academic Staff</a>
                        </li>
                        <li><a href="{{ route('users.create', ['type' => 'academic_staff']) }}">Add New Academic Staff</a>
                        </li>
                        <li><a href="{{ route('users.create', ['type' => 'non_academic_staff']) }}">Add New Non Academic
                                Staff</a></li>
                    </ul>
                </li>

                <li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
                        <i class="material-symbols-outlined">groups</i>
                        <span class="nav-text">Admins</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('users.index', ['type' => 'admins']) }}">Admins</a></li>
                        <li><a href="{{ route('users.create', ['type' => 'admins']) }}">Add New Admins</a></li>
                    </ul>
                </li>
                @endif

                <li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
                        <i class="material-symbols-outlined">library_books</i>
                        <span class="nav-text">Courses</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('courses.index') }}">Courses</a></li>
                        <li><a href="{{ route('courses.create') }}">Add New Courses</a></li>
                    </ul>
                </li>

                <li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
                        <i class="material-symbols-outlined">library_books</i>
                        <span class="nav-text">Assessments</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('assessments.index') }}">Assessments</a></li>
                        <li><a href="{{ route('assessments.create') }}">Add New Assessments</a></li>
                    </ul>
                </li>
                @if (!auth()->user()->hasRole('lecturer'))
                <li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
                        <i class="material-symbols-outlined">corporate_fare</i>
                        <span class="nav-text">Organizations</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('organization.index') }}">Club & Organization</a></li>
                        <li><a href="{{ route('organization.create') }}">Add New Organization</a></li>
                    </ul>
                </li>

                <li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
                        <i class="material-symbols-outlined">auto_awesome_motion</i>
                        <span class="nav-text">Projects</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('projects.index') }}">Non Academic Projects</a></li>
                        <li><a href="{{ route('projects.create') }}">Add New Project</a></li>
                    </ul>
                </li>
                @endif
            @endif
        </ul>
        <div class="copyright">
            <!-- <p class="fs-12">BY : ALEXLANKA</p> -->
        </div>
    </div>
</div>
