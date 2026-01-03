<div class="list-sec">

    <h4 class="text-center">Our Committees</h4>

    <ul id="menu-list">

        <li class="{{ request()->is('AICTE_Statutory') ? 'active' : '' }}"><a href="{{ url('AICTE_Statutory') }}">Antiragging Committee</a></li>

        <li class="{{ request()->is('sc_st_committee') ? 'active' : '' }}"><a href="{{ url('sc_st_committee') }}" >SC & ST committee</a></li>

        <li class="{{ request()->is('iqac') ? 'active' : '' }}"><a href="{{ url('iqac') }}" >IQAC</a></li>

        <li class="{{ request()->is('grmic') ? 'active' : '' }}"><a href="{{ url('grmic') }}" >Grievance Redressal Mechanism</a></li>
        

    </ul>

</div>