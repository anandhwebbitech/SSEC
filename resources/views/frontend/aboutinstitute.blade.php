<div class="list-sec">
    <h4 class="text-center">About Institute</h4>

    <div class="list-overview">
        <ul>
            <li class="{{ request()->is('about') ? 'active' : '' }}">
                <a href="{{ url('about') }}">An Overview</a>
            </li>

            <li class="{{ request()->is('vision') ? 'active' : '' }}">
                <a href="{{ url('vision') }}">Vision & Mission</a>
            </li>

            <li class="{{ request()->is('group-companies') ? 'active' : '' }}">
                <a href="{{ url('group-companies') }}">Group of Companies</a>
            </li>

            <li class="{{ request()->is('core-values') ? 'active' : '' }}">
                <a href="{{ url('core-values') }}">Core Values</a>
            </li>

            <li class="{{ request()->is('chairman') ? 'active' : '' }}">
                <a href="{{ url('chairman') }}">Chairman’s Message</a>
            </li>

            <li class="{{ request()->is('correspondent') ? 'active' : '' }}">
                <a href="{{ url('correspondent') }}">Correspondent Message</a>
            </li>

            <li class="{{ request()->is('pricipals-message') ? 'active' : '' }}">
                <a href="{{ url('pricipals-message') }}">Principal’s Message</a>
            </li>

            <li class="{{ request()->is('ceo-message') ? 'active' : '' }}">
                <a href="{{ url('ceo-message') }}">CEO’s Message</a>
            </li>

            <li class="{{ request()->is('deans-message') ? 'active' : '' }}">
                <a href="{{ url('deans-message') }}">Dean’s Message</a>
            </li>

            <li class="{{ request()->is('board-of-management') ? 'active' : '' }}">
                <a href="{{ url('board-of-management') }}">Board of Management</a>
            </li>

            <li>
                <a href="{{ asset('assets/documents/MD_2025.pdf')}}" target="_blank">Mandatory Disclosure</a>
            </li>

            <li class="{{ request()->is('committee') ? 'active' : '' }}">
                <a href="{{ url('committee') }}">Committee</a>
            </li>

            <li class="{{ request()->is('academic-calendar') ? 'active' : '' }}">
                <a href="{{ url('academic-calendar') }}">Academic Calendar</a>
            </li>

            <li class="{{ request()->is('AICTE_Statutory') ? 'active' : '' }}">
                <a href="{{ url('AICTE_Statutory') }}">AICTE Statutory Committees</a>
            </li>

            <li class="{{ request()->is('administration') ? 'active' : '' }}">
                <a href="{{ url('administration') }}">Administration</a>
            </li>

            <li class="{{ request()->is('organogram') ? 'active' : '' }}">
                <a href="{{ url('organogram') }}">Organogram</a>
            </li>
        </ul>
    </div>
</div>
