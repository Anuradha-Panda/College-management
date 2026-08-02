<aside id="leftsidebar" class="sidebar">
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#dashboard"><i class="zmdi zmdi-home"></i></a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane stretchRight active" id="dashboard">
            <div class="menu">
                <ul class="list">
                    <li>
                        <div class="user-info">
                            <div class="image">
                                <a href=""><img src="{{ asset('assets/images/profile_av.jpg') }}"
                                        alt="User" /></a>
                            </div>
                            <div class="detail">
                                <h4>{{ Auth::guard('admin')->user()->username }}</h4>
                                <small>{{ Auth::guard('admin')->user()->email }}</small>
                            </div>
                        </div>
                    </li>
                    <li class="header">MAIN</li>
                    <li class="{{ request()->is('admin/dashboard') ? 'active open' : '' }}">
                        <a href="{{ route('admin.dashboard') }}"><i
                                class="zmdi zmdi-home"></i><span>Dashboard</span></a>
                    </li>
                    <li
                        class="{{ request()->is('admin/academic-years') ? 'active open' : '' }}{{ request()->is('admin/course') ? 'active open' : '' }}">
                        <a href="javascript:void(0);" class="menu-toggle"><i
                                class="zmdi zmdi-collection-text"></i><span>Master</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a class="{{ request()->is('admin/academic-years') ? 'active_li' : '' }}"
                                    href="{{ route('academic-years.index') }}">Academic Years</a>
                            </li>
                            <li>
                                <a class="{{ request()->is('admin/course') ? 'active_li' : '' }}"
                                    href="{{ route('course.index') }}">Course</a>
                            </li>
                            <li>
                                <a class="{{ request()->is('admin/branch') ? 'active_li' : '' }}"
                                    href="{{ route('branch.index') }}">Branches</a>
                            </li>
                        </ul>
                    </li>

                    <li
                        class="{{ request()->is('admin/teacher') ? 'active open' : '' }}{{ request()->is('admin/staff') ? 'active open' : '' }}{{ request()->is('admin/sub-admin') ? 'active open' : '' }}">
                        <a href="javascript:void(0);" class="menu-toggle"><i
                                class="zmdi zmdi-accounts-outline"></i><span>Employee</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a class="{{ request()->is('admin/teacher') ? 'active_li' : '' }}"
                                    href="{{ route('teacher.index') }}">Teacher</a>
                            </li>
                            <li>
                                <a class="{{ request()->is('admin/staff') ? 'active_li' : '' }}"
                                    href="{{ route('staff.index') }}">Staff</a>
                            </li>
                            <li>
                                <a class="{{ request()->is('admin/sub-admin') ? 'active_li' : '' }}"
                                    href="{{ route('sub-admin.index') }}">Sub Admin</a>
                            </li>
                        </ul>
                    </li>

                    <li
                        class="{{ request()->is('admin/attendance') ? 'active open' : '' }}{{ request()->is('admin/report-attendance') ? 'active open' : '' }}">
                        <a href="javascript:void(0);" class="menu-toggle"><i class="zmdi zmdi-check"></i>
                            <span>Attendance</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a class="{{ request()->is('admin/attendance') ? 'active_li' : '' }}"
                                    href="{{ route('attendance.create') }}">Add Attendance</a>
                            </li>
                            <li>
                                <a class="{{ request()->is('admin/report-attendance') ? 'active_li' : '' }}"
                                    href="{{ route('report-attendance.index') }}">Attendance Report </a>
                            </li>
                        </ul>
                    </li>

                    <li
                        class="{{ request()->is('admin/visitor-inquiry') ? 'active open' : '' }}{{ request()->is('admin/visitor-inquiry-details') ? 'active open' : '' }}">
                        <a href="javascript:void(0);" class="menu-toggle"><i class="zmdi zmdi-account-box"></i>
                            <span>Front Office</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a class="{{ request()->is('admin/visitor-inquiry') ? 'active_li' : '' }}"
                                    href="{{ route('visitor-inquiry.index') }}">Visitor Inquiry For</a>
                            </li>
                            <li>
                                <a class="{{ request()->is('admin/visitor-inquiry-details') ? 'active_li' : '' }}"
                                    href="{{ route('visitor-inquiry-details.index') }}">Visitor Inquiry Details</a>
                            </li>
                        </ul>
                    </li>

                    <li
                        class="{{ request()->is('admin/vehicle') ? 'active open' : '' }} {{ request()->is('admin/driver') ? 'active open' : '' }}{{ request()->is('admin/vehicle') ? 'active open' : '' }} {{ request()->is('admin/expenses-report') ? 'active open' : '' }}">
                        <a href="javascript:void(0);" class="menu-toggle"><i class="zmdi zmdi-bus"></i>
                            <span>Transport</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a class="{{ request()->is('admin/vehicle') ? 'active_li' : '' }}"
                                    href="{{ route('vehicle.index') }}">Vechile</a>
                            </li>
                            <li>
                                <a class="{{ request()->is('admin/driver') ? 'active_li' : '' }}"
                                    href="{{ route('driver.index') }}">Driver</a>
                            </li>
                            <li>
                                <a class="{{ request()->is('admin/vehicle-expenses') ? 'active_li' : '' }}"
                                    href="{{ route('vehicle-expenses.index') }}">Add Expenses</a>
                            </li>
                            <li>
                                <a class="{{ request()->is('admin/expenses-report') ? 'active_li' : '' }}"
                                    href="{{ route('expenses-report.index') }}"> Expenses Report</a>
                            </li>
                        </ul>
                    </li>
                    <li class="{{ request()->routeIs('agent.*') ? 'active open' : '' }}">
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="zmdi zmdi-collection-text"></i>
                            <span>Agent</span>
                        </a>

                        <ul class="ml-menu">
                            <li>
                                <a class="{{ request()->routeIs('agent.create') ? 'active_li' : '' }}"
                                    href="{{ route('agent.create') }}">
                                    Add Agent
                                </a>
                            </li>

                            <li>
                                <a class="{{ request()->routeIs('agent.index') ? 'active_li' : '' }}"
                                    href="{{ route('agent.index') }}">
                                    Agent List
                                </a>
                            </li>
                        </ul>
                    </li>


                    <li
                        class="{{ request()->routeIs(
                            'btech-fee-structure.*',
                            'diploma-fee-structure.*',
                            'mba-fee-structure.*',
                            'plus-two-fee-structure.*',
                            'fee-list.*',
                        )
                            ? 'active open'
                            : '' }}">

                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="zmdi zmdi-balance"></i>
                            <span>Fee Structure</span>
                        </a>

                        <ul class="ml-menu">
                            <li>
                                <a class="{{ request()->routeIs('btech-fee-structure.*') ? 'active_li' : '' }}"
                                    href="{{ route('btech-fee-structure.create') }}">
                                    Add B.TECH Fee
                                </a>
                            </li>

                            <li>
                                <a class="{{ request()->routeIs('diploma-fee-structure.*') ? 'active_li' : '' }}"
                                    href="{{ route('diploma-fee-structure.create') }}">
                                    Add Diploma Fee
                                </a>
                            </li>

                            <li>
                                <a class="{{ request()->routeIs('mba-fee-structure.*') ? 'active_li' : '' }}"
                                    href="{{ route('mba-fee-structure.create') }}">
                                    Add MBA Fee
                                </a>
                            </li>

                            <li>
                                <a class="{{ request()->routeIs('plus-two-fee-structure.*') ? 'active_li' : '' }}"
                                    href="{{ route('plus-two-fee-structure.create') }}">
                                    Add +2 Fee
                                </a>
                            </li>

                            <li>
                                <a class="{{ request()->routeIs('fee-list.*') ? 'active_li' : '' }}"
                                    href="{{ route('fee-list.index') }}">
                                    Fee Listing
                                </a>
                            </li>
                        </ul>
                    </li>



                    <li class="{{ request()->routeIs('student.*') ? 'active open' : '' }}">
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="zmdi zmdi-graduation-cap"></i>

                            <span>Student</span>
                        </a>

                        <ul class="ml-menu">
                            <li>
                                <a class="{{ request()->routeIs('student.create') ? 'active_li' : '' }}"
                                    href="{{ route('student.create') }}">
                                    Add Student
                                </a>
                            </li>

                            <li>
                                <a class="{{ request()->routeIs('student.index') ? 'active_li' : '' }}"
                                    href="{{ route('student.index') }}">
                                    View Students
                                </a>
                            </li>
                        </ul>
                    </li>



                    <li
                        class="
                        {{ request()->is('admin/area-managment*') ? 'active open' : '' }}
                        {{ request()->is('admin/rack-managment*') ? 'active open' : '' }}
                        {{ request()->is('admin/shelf-managment*') ? 'active open' : '' }}
                        {{ request()->is('admin/purchase-source*') ? 'active open' : '' }}
                        {{ request()->is('admin/publisher*') ? 'active open' : '' }}
                        {{ request()->is('admin/author*') ? 'active open' : '' }}
                        {{ request()->is('admin/categories*') ? 'active open' : '' }}
                        {{ request()->is('admin/book*') ? 'active open' : '' }}
                    ">
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="zmdi zmdi-library"></i>
                            <span>Book Library</span>
                        </a>

                        <ul class="ml-menu">

                            <li>
                                <a class="{{ request()->is('admin/area-managment*') ? 'active_li' : '' }}"
                                    href="{{ route('area-managment.index') }}">Area Management</a>
                            </li>

                            <li>
                                <a class="{{ request()->is('admin/rack-managment*') ? 'active_li' : '' }}"
                                    href="{{ route('rack-managment.index') }}">Rack Management</a>
                            </li>

                            <li>
                                <a class="{{ request()->is('admin/shelf-managment*') ? 'active_li' : '' }}"
                                    href="{{ route('shelf-managment.index') }}">Shelf Management</a>
                            </li>

                            <li>
                                <a class="{{ request()->is('admin/purchase-source*') ? 'active_li' : '' }}"
                                    href="{{ route('purchase-source.index') }}">Purchase Source</a>
                            </li>

                            <li>
                                <a class="{{ request()->is('admin/publisher*') ? 'active_li' : '' }}"
                                    href="{{ route('publisher.index') }}">Publisher</a>
                            </li>

                            <li>
                                <a class="{{ request()->is('admin/author*') ? 'active_li' : '' }}"
                                    href="{{ route('author.index') }}">Author</a>
                            </li>

                            <li>
                                <a class="{{ request()->is('admin/categories*') ? 'active_li' : '' }}"
                                    href="{{ route('categories.index') }}">Categories</a>
                            </li>

                            <li>
                                <a class="{{ request()->is('admin/book*') ? 'active_li' : '' }}"
                                    href="{{ route('book.index') }}">Book</a>
                            </li>

                        </ul>
                    </li>




                    <ul class="mt-5"></ul>
                    <li class="mb-5"></li>
                </ul>
                <div class="mt-2">

                </div>
            </div>
        </div>
    </div>
</aside>
<style>
    .tab-content .list li {
        font-weight: bold;
        color: black !important;
    }

    .active_li {
        color: #a255c0  !important;
    }
</style>
