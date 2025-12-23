<div class="vertical-menu">
<?php $routeName = Request::route()->getName(); ?>
    <div data-simplebar class="h-100">
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">
                <li @if($routeName == 'dashboard') class="mm-active" @endif><a href="{{url('/dashboard')}}" class="waves-effect"><i class="bx bx-card"></i><span key="t-calendar">Dashboard</span></a></li>
                <li @if($routeName == 'projectdashboard') class="mm-active" @endif><a href="{{url('/projectdashboard')}}" class="waves-effect"><i class="bx bx-aperture"></i><span key="t-calendar">Project dashboard</span></a></li>

                <li class="menu-title" key="t-menu">Dialer Lists</li>
                <li @if($routeName == 'leads') class="mm-active" @endif><a href="{{url('/leads')}}" class="waves-effect"><i class="bx bx-globe"></i><span key="t-calendar">Leads Management</span></a></li>
               <!--  <li @if($routeName == 'shiftleads') class="mm-active" @endif><a href="{{url('/shiftleads')}}" class="waves-effect"><i class="bx bx-repeat"></i><span key="t-calendar">Shift Leads</span></a></li> -->
                <li @if($routeName == 'leadstatus') class="mm-active" @endif><a href="{{url('/leadstatus')}}" class="waves-effect"><i class="bx bx-dialpad-alt"></i><span key="t-calendar">List Details</span></a></li>

                <li class="menu-title" key="t-menu">Call Logs</li>
                <li @if($routeName == 'outbounds') class="mm-active" @endif><a href="{{url('/outbounds')}}" class="waves-effect"><i class="bx bx-phone-call"></i><span key="t-calendar">Outgoing Calls</span></a></li>
                <li @if($routeName == 'inbounds') class="mm-active" @endif><a href="{{url('/inbounds')}}" class="waves-effect"><i class="bx bx-phone-incoming"></i><span key="t-calendar">Incoming Calls</span></a></li>
                <li @if($routeName == 'missed') class="mm-active" @endif><a href="{{url('/missedcalls')}}" class="waves-effect"><i class="bx bx-undo"></i><span key="t-calendar">Missed Calls</span></a></li>
                <li @if($routeName == "newmissed") class="mm-active" @endif><a href="{{url("/newmissedcalls")}}" class="waves-effect"><i class="bx bx-phone-off"></i><span key="t-calendar">New Missed Report</span> <span class="badge bg-danger rounded-pill">NEW</span></a></li>

                <li class="menu-title" key="t-menu">Call Recordings</li>
                <li @if($routeName == 'outrecords') class="mm-active" @endif><a href="{{url('/outrecords')}}" class="waves-effect"><i class="bx bx-support"></i><span key="t-calendar">Outgoing Calls</span></a></li>
                <li @if($routeName == 'inrecords') class="mm-active" @endif><a href="{{url('/inrecords')}}" class="waves-effect"><i class="bx bx-microphone"></i><span key="t-calendar">Incoming Calls</span></a></li>
                <li @if($routeName == 'evaluations') class="mm-active" @endif><a href="{{url('/evaluationlists')}}" class="waves-effect"><i class="bx bx-data"></i><span key="t-calendar">Evaluations</span></a></li>
                <li class="menu-title" key="t-menu">Menu</li>
                <li @if($routeName == 'enquiries') class="mm-active" @endif><a href="{{url('/enquiries')}}" class="waves-effect"><i class="bx bx-directions"></i><span key="t-calendar">Inquiry lists</span></a></li>
                <li @if($routeName == 'agent') class="mm-active" @endif><a href="{{url('/agent')}}" class="waves-effect"><i class="bx bx-user-pin"></i><span key="t-calendar">Agent</span></a></li>
                <li @if($routeName == 'demo1') class="mm-active" @endif><a href="{{url('/demo1')}}" class="waves-effect"><i class="bx bx-user-circle"></i><span key="t-demo1">Demo1</span></a></li>
                <li class="menu-title" key="t-menu">Agent Reports</li>
                <li @if($routeName == 'kpilogs') class="mm-active" @endif><a href="{{url('/kpi-logs')}}" class="waves-effect"><i class="bx bx-time-five"></i><span key="t-calendar">KPI Performance</span></a></li>
                <li @if($routeName == 'performance') class="mm-active" @endif><a href="{{url('/agent-performance')}}" class="waves-effect"><i class="bx bx-walk"></i><span key="t-calendar">Agent Performance</span></a></li>
                <!-- <li @if($routeName == 'performance') class="mm-active" @endif><a href="{{url('/agent-logs')}}" class="waves-effect"><i class="bx bx-time-five"></i><span key="t-calendar">Agent Logs</span></a></li> -->
                <li @if($routeName == 'agent-time') class="mm-active" @endif><a href="{{url('/agent-time')}}" class="waves-effect"><i class="bx bx-stopwatch"></i><span key="t-calendar">Time Details</span></a></li>
                <li @if($routeName == 'agent-schedule') class="mm-active" @endif><a href="{{url('/agent-schedule')}}" class="waves-effect"><i class="bx bx-shield-quarter"></i><span key="t-calendar">Schedule Details</span></a></li>
                <li @if($routeName == 'agent-pause') class="mm-active" @endif><a href="{{url('/agent-pause')}}" class="waves-effect"><i class="bx bx-pause-circle"></i><span key="t-calendar">Pause Details</span></a></li>
                <li @if($routeName == 'agentpause') class="mm-active" @endif><a href="{{url('/agentpause')}}" class="waves-effect"><i class="bx bx-bar-chart-alt-2"></i><span key="t-calendar">New Pause Details</span> <span class="badge bg-danger rounded-pill">NEW</span></a></li>

                <!-- <li @if($routeName == 'user') class="mm-active" @endif><a href="{{url('/user')}}" class="waves-effect"><i class="bx bx-user-pin"></i><span key="t-calendar">User Details</span></a></li> -->
            </ul>
        </div>
    </div>
</div> 






