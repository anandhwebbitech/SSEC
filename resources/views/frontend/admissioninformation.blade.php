<div class="list-sec admission">
    <h4 class="text-center">Admissions Information</h4>
    <ul id="menu-list">
        <ul id="menu-list">
            <li class="{{ request()->is('courses-intake') ? 'active' : '' }}" ><a href="{{ url('courses-intake') }}" >Courses Intake</a></li>
            <li class="{{ request()->is('eligiblity') ? 'active' : '' }}" ><a href="{{ url('eligiblity') }}" >Admission Norms</a></li>
            <li class="{{ request()->is('fee') ? 'active' : '' }}" ><a href="{{ url('fee') }}" >Tution Fees</a></li>
            <li class="{{ request()->is('scholarship') ? 'active' : '' }}" ><a href="{{ url('scholarship') }}" >Scholarship</a></li>
            <li class="{{ request()->is('cutoff') ? 'active' : '' }}" ><a href="{{ url('cutoff') }}" >Cut Off</a></li>
            <li class="{{ request()->is('how_to_apply') ? 'active' : '' }}" ><a href="{{ url('how_to_apply') }}" >How to Apply</a></li>

        </ul>
    </ul>
</div>