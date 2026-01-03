@extends('frontend.app')
 @section('content')

    <div class="pages-banner-area">
        <div class="container-wrapper">
            <div class="row">
                <div class="col-lg-7">
                    <div class="pages-title">
                        <h2>Cut Off </h2>
                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>
                            <li class="d-inline-block">
                                Cut Off
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="pages-image">
                        <img src="{{ asset('assets/img/pages/pages-1.jpg')}}" alt="pages-image">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pt-60 pb-60">
        <div class="container-wrapper">
            <div class="department">
                <div class="clearfix">
                    <div class="row">
                        <div class="col-md-8 col-12 order-md-0 order-1 ">
                            <div class="department-features mb-5">
                                <div class="">
                                    <h4 class="spl-sub-title mt-3">Cut Off </h4>
                                    <div class="groups">
                                        <div class="fees_structure scholarship">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>College Code</th>
                                                        <th>College Name</th>
                                                        <th>Branch Code</th>
                                                        <th>Branch Name</th>
                                                        <th>OC</th>
                                                        <th>BC</th>
                                                        <th>BCM</th>
                                                        <th>MBC</th>
                                                        <th>MBCDNC</th>
                                                        <th>MBCV</th>
                                                        <th>SC</th>
                                                        <th>SCA</th>
                                                        <th>ST</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>2673</td>
                                                        <td>Sree Sakthi Engineering College (Autonomous), 899/1 &amp; 898/2, Bettathapuram, Bilichi Village, Karamadai, Coimbatore-641104.</td>
                                                        <td>AD</td>
                                                        <td>Artificial Intelligence and Data Science</td>
                                                        <td>151</td>
                                                        <td>131.5</td>
                                                        <td>90.5</td>
                                                        <td>138.5</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>112.5</td>
                                                        <td>104.5</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>2673</td>
                                                        <td>Sree Sakthi Engineering College (Autonomous), 899/1 &amp; 898/2, Bettathapuram, Bilichi Village, Karamadai, Coimbatore-641104.</td>
                                                        <td>AM</td>
                                                        <td>COMPUTER SCIENCE AND ENGINEERING (AI AND MACHINE LEARNING)</td>
                                                        <td>145.5</td>
                                                        <td>133</td>
                                                        <td>***</td>
                                                        <td>132.5</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>125.5</td>
                                                        <td>116</td>
                                                        <td>110.5</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2673</td>
                                                        <td>Sree Sakthi Engineering College (Autonomous), 899/1 &amp; 898/2, Bettathapuram, Bilichi Village, Karamadai, Coimbatore-641104.</td>
                                                        <td>CE</td>
                                                        <td>CIVIL ENGINEERING</td>
                                                        <td>120</td>
                                                        <td>102</td>
                                                        <td></td>
                                                        <td>115</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>100</td>
                                                        <td>104.5</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>2673</td>
                                                        <td>Sree Sakthi Engineering College (Autonomous), 899/1 &amp; 898/2, Bettathapuram, Bilichi Village, Karamadai, Coimbatore-641104.</td>
                                                        <td>CS</td>
                                                        <td>COMPUTER SCIENCE AND ENGINEERING</td>
                                                        <td>151.5</td>
                                                        <td>144</td>
                                                        <td>131.5</td>
                                                        <td>132</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>112.5</td>
                                                        <td>117.5</td>
                                                        <td>106.5</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2673</td>
                                                        <td>Sree Sakthi Engineering College (Autonomous), 899/1 &amp; 898/2, Bettathapuram, Bilichi Village, Karamadai, Coimbatore-641104.</td>
                                                        <td>EC</td>
                                                        <td>ELECTRONICS AND COMMUNICATION ENGINEERING</td>
                                                        <td>146.5</td>
                                                        <td>120.5</td>
                                                        <td>94</td>
                                                        <td>127.5</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>111</td>
                                                        <td>119</td>
                                                        <td>135.5</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2673</td>
                                                        <td>Sree Sakthi Engineering College (Autonomous), 899/1 &amp; 898/2, Bettathapuram, Bilichi Village, Karamadai, Coimbatore-641104.</td>
                                                        <td>EE</td>
                                                        <td>ELECTRICAL AND ELECTRONICS ENGINEERING</td>
                                                        <td>129.5</td>
                                                        <td>112.5</td>
                                                        <td></td>
                                                        <td>115.5</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>114</td>
                                                        <td>115.5</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>2673</td>
                                                        <td>Sree Sakthi Engineering College (Autonomous), 899/1 &amp; 898/2, Bettathapuram, Bilichi Village, Karamadai, Coimbatore-641104.</td>
                                                        <td>IT</td>
                                                        <td>INFORMATION TECHNOLOGY</td>
                                                        <td>151</td>
                                                        <td>125</td>
                                                        <td>130.5</td>
                                                        <td>130</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>125</td>
                                                        <td>126</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>2673</td>
                                                        <td>Sree Sakthi Engineering College (Autonomous), 899/1 &amp; 898/2, Bettathapuram, Bilichi Village, Karamadai, Coimbatore-641104.</td>
                                                        <td>ME</td>
                                                        <td>MECHANICAL ENGINEERING</td>
                                                        <td>114.5</td>
                                                        <td>103.5</td>
                                                        <td></td>
                                                        <td>108.5</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>101.5</td>
                                                        <td>99</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>2673</td>
                                                        <td>Sree Sakthi Engineering College (Autonomous), 899/1 &amp; 898/2, Bettathapuram, Bilichi Village, Karamadai, Coimbatore-641104.</td>
                                                        <td>SC</td>
                                                        <td>Computer Science and Engineering (Cyber Security)</td>
                                                        <td>148.5</td>
                                                        <td>129</td>
                                                        <td>140.5</td>
                                                        <td>129.5</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>123.5</td>
                                                        <td>145</td>
                                                        <td>133.5</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-12  order-md-1 order-0 mb-md-0 mb-3">
                            @include('frontend.admissioninformation')

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
