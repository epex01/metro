
@extends('layouts.dash')
@section('title', $title)
@section('styles')
@parent
<link rel="stylesheet" href="{{ asset('dash2/css/style.css') }}" id="stylesheet">
@endsection

@section('content')
    <!-- Page title -->
   <!-- Page content -->
<div class="page-content">
        <!-- Page title -->
<div class="page-title mt-5 mb-3 my-md-5">
<div class="row justify-content-between align-items-center">
<div class="mb-3 col-md-6 mb-md-0">
    <h5 class="mb-0 text-white h3 font-weight-400">AI Auto-Trading Plans</h5>
</div>
</div>
</div>
<!---->

<div>
</div>    <div>
</div>       
<div class="row">
      <x-danger-alert />
    <x-success-alert />
<div class="col-md-12">
<div class="card">
    <div class="card-body">
        <div class="col-md-7">
            <h6 class="text-primary h5">Invest in an AI Plan</h6>
            <p>Make your money work for you and earn profits by investing in our world-class auto-trading AI Plans.</p>
        </div>
       <div wire:id="gKT5EAWYTjJn9Iw3SPRk" wire:initial-data="{&quot;fingerprint&quot;:{&quot;id&quot;:&quot;gKT5EAWYTjJn9Iw3SPRk&quot;,&quot;name&quot;:&quot;user.investment-plan&quot;,&quot;locale&quot;:&quot;en&quot;,&quot;path&quot;:&quot;dashboard\/buy-plan&quot;,&quot;method&quot;:&quot;GET&quot;,&quot;v&quot;:&quot;acj&quot;},&quot;effects&quot;:{&quot;listeners&quot;:[]},&quot;serverMemo&quot;:{&quot;children&quot;:[],&quot;errors&quot;:[],&quot;htmlHash&quot;:&quot;8b487f94&quot;,&quot;data&quot;:{&quot;planSelected&quot;:[],&quot;amountToInvest&quot;:0,&quot;disabled&quot;:&quot;disabled&quot;,&quot;paymentMethod&quot;:&quot;Account Balance&quot;,&quot;feedback&quot;:&quot;&quot;},&quot;dataMeta&quot;:{&quot;models&quot;:{&quot;planSelected&quot;:{&quot;class&quot;:&quot;App\\Models\\Plans&quot;,&quot;id&quot;:10,&quot;relations&quot;:[],&quot;connection&quot;:&quot;mysql&quot;}}},&quot;checksum&quot;:&quot;b846239b3601c5e912c0b77eb1697c5d8ee3585edde224bd8770777d89cc1173&quot;}}">
<div class="mt-4 row">
<div class="col-12">
    <div class="card shadow-none">
        <div>
</div>                    <div>
</div>                    <div class="card-body">
            <div class="rounded p-3 mb-4 shadow option2 bg-light border border-primary" id="acnt">
                <!--<i class="far fa-wallet mr-3"></i>-->
                <!--<h6 class="mr-2 my-0"></span> <h6>-->
                <small class="text-muted" style="font-size:0.7rem !important">ACCOUNT BALANCE</small>
                <h6 class="my-0">
                  {{ Auth::user()->currency }}{{ number_format(Auth::user()->account_bal) }}
                </h6>
            </div>
            <p>Choose Plan</p>
            <div class="row">
                <!---->
                @forelse ($plans as $plan)                           
                <div class="mb-4 col-lg-4 ">
                        <div class="card-deck">
                            <div class="text-center border-0 rounded-lg shadow-lg card card-pricing hover-scale-50 bg-primary popular">
                                <!--<div class="py-0 border-0 card-header">-->
                                <!--	<span class="px-4 py-1 mx-auto bg-white shadow-sm h6 d-inline-block rounded-bottom">SUPERIOR AI</span>-->
                                <!--</div>-->
                                <div class="card-body pb-5">
                                    <small class="text-white" style="font-size:0.9rem !important; text-transform:uppercase">{{$plan->name}}</small>
                                    <hr class="my-4 divider divider-fade divider-dark w-100" />
                                    <ul class="text-white list-unstyled">
                                        <li> 
                                            <small style="color:#939598">Minimum Amount:</small>
                                            <h6 class="text-white">{{Auth::user()->currency}}{{number_format($plan->min_price)}}</h6>
                                        </li>
                                        <li> 
                                            <small style="color:#939598">Maximum Amount:</small>
                                            <h6 class="text-white">{{Auth::user()->currency}}{{number_format($plan->max_price)}}</h6>
                                        </li>
                                        <!--<li>-->
                                        <!--	<small style="color:#939598">ROI:</small>-->
                                        <!--	<h6 class="text-white">0% - 0%</h6>-->
                                        <!--</li>-->
                                        <!--<li class="mb-0">-->
                                        <!--	<small style="color:#939598">Duration:</small>-->
                                        <!--	<h6 class="text-white">30 Days</h6>-->
                                        <!--</li>-->
                                    </ul>
                                    <hr class="my-4 divider divider-fade divider-dark w-100" />
                                                                                        <!-- Button -->
                                                                                        @if (!$uplan)
                                        <div class="mt-5">
                                            <form method="post" action="{{route('joinplan')}}">
                                                <h6 class="text-white">Amount to invest</h6>
                                                <input type="number" min="{{$plan->min_price}}" max="{{$plan->max_price}}" name="iamount" placeholder="{{Auth::user()->currency}}{{$plan->min_price}} - {{Auth::user()->currency}}{{$plan->max_price}}" class="form-control text-white mb-3" style="background:rgba(0,0,0,0); border-color:#353535">
                                                <input type="hidden" name="duration" value="{{$plan->expiration}}">
                                                <input type="hidden" name="id" value="{{ $plan->id }}">
                                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                <input type="submit" class="btn btn btn-neutral w-100" value="Confirm & Invest" >
                                            </form>
                                        </div>
                                         @else
								<button class="btn btn-block pricing-action btn-primary" disabled>Join Plan</button>
								@endif                                           <!---->
                                    <!--	<form action='https://account.ai-cryptotrading.com/dashboard/enter-amount' method="POST">-->
                                    <!--		<input type="hidden" name="_token" value="Xri8w2f2gIZtEb6fVwJAPAah4xLEDrDF6qSolA39">-->
                                    <!--		<div class="form-group">-->
                                    <!--			<input type="hidden" value="" name="method">-->
                                    <!--			<button class="mb-3 btn btn-sm btn-neutral" type='submit'><i-->
                                    <!--					class="fa fa-plus"></i> Request withdrawal</button>-->
                                    <!--		</div>-->
                                    <!--	</form>-->
                                    <!---->
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
						<div class="col-lg-12">
							<div class="pricing-table card purple border bg-{{$bg}} p-4 text-center">
								<h4 class="text-{{$text}}">No Investment Plan at the moment.</h4>
							</div>
						</div>
                    @endforelse
                                               
                                               
@endsection

