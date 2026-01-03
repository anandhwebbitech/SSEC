<div class="list-sec">
    <h4 class="text-center">Campus Life</h4>
    <div class="list-overview">
        <ul>
            <li class="{{ request()->is('campus-virtual-tour') ? 'active' : '' }}" ><a href="{{ url('campus-virtual-tour') }}">Campus Virtual Tour</a></li>
            <li class="" ><a href="javascript:void(0)">Infrastructure</a></li>
            <li class="{{ request()->is('library') ? 'active' : '' }}"  class="active"><a href="{{ url('library') }}">Library</a></li>
            <li class="{{ request()->is('food-court') ? 'active' : '' }}" ><a href="{{ url('food-court') }}">Food Court</a></li>
            <li class="{{ request()->is('hostel') ? 'active' : '' }}" ><a href="{{ url('hostel') }}">Hostel</a></li>
            <li class="{{ request()->is('transport') ? 'active' : '' }}" ><a href="{{ url('transport') }}">Transport</a></li>
            <li class="{{ request()->is('clubs-cells') ? 'active' : '' }}" ><a href="{{ url('clubs-cells') }}">Clubs & Cells</a></li>
            <li class="{{ request()->is('fitness-centre') ? 'active' : '' }}" ><a href="{{ url('fitness-centre') }}">Fitness</a></li>
            <li class="" ><a href="javascript:void(0)">Center</a></li>
            <li class="{{ request()->is('campus-sports') ? 'active' : '' }}" ><a href="{{ url('campus-sports') }}">Sports</a></li>
            <li class="{{ request()->is('atm') ? 'active' : '' }}" ><a href="{{ url('atm') }}">ATM</a></li>
        </ul>
    </div>
</div>