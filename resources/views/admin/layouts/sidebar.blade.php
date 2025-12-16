<ul class="metismenu" id="menu">
    @if(Request::is('admin*'))
    <li>
        <a href="{{ route('admin.dashboard') }}">
            <div class="parent-icon"><i class='bx bx-home-circle'></i>
            </div>
            <div class="menu-title">Dashboard</div>
        </a>
    </li>

     <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='fa fa-university '></i>
            </div>
            <div class="menu-title">Academic</div>
        </a>
        <ul>
            <li>
                <a href="{{ route('admin.ac-class.index') }}">
                    <i class="bx bx-right-arrow-alt"></i>
                    Class list
                </a>
            </li>
            <li>
                <a href="{{ route('admin.ac-section.index') }}">
                    <i class="bx bx-right-arrow-alt"></i>
                    Section list
                </a>
            </li>
            <li>
                <a href="{{ route('admin.ac-department.index') }}">
                    <i class="bx bx-right-arrow-alt"></i>
                    Department list
                </a>
            </li>
            <li>
                <a href="{{ route('admin.ac-subject.index') }}">
                    <i class="bx bx-right-arrow-alt"></i>
                    Subject list
                </a>
            </li>

        </ul>
    </li>

    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='fa fa-user'></i>
            </div>
            <div class="menu-title">Staff</div>
        </a>
        <ul>
            <li>
                <a href="{{ route('admin.staff-member.index') }}">
                    <i class="bx bx-right-arrow-alt"></i>
                    Member list
                </a>
            </li>
            <li>
                <a href="{{ route('admin.staff-designation.index') }}">
                    <i class="bx bx-right-arrow-alt"></i>
                    Designation list
                </a>
            </li>

        </ul>
    </li>

     <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='fa fa-users'></i>
            </div>
            <div class="menu-title">Committee</div>
        </a>
        <ul>
            <li>
                <a href="{{ route('admin.committee.index') }}">
                    <i class="bx bx-right-arrow-alt"></i>
                    Committee list
                </a>
            </li>
            <li>
                <a href="{{ route('admin.committee-member.index') }}">
                    <i class="bx bx-right-arrow-alt"></i>
                    Member list
                </a>
            </li>
            <li>
                <a href="{{ route('admin.committee-designation.index') }}">
                    <i class="bx bx-right-arrow-alt"></i>
                    Designation list
                </a>
            </li>

        </ul>
    </li>
    @endif
</ul>
