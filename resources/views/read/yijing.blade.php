
@extends('layouts.website-mini')
@section('dynamicMeta')@include('modules._meta', $datas['tdkData'])@endsection
@section('content')

<script type="text/javascript" src="{{$commonAssetUrl}}/classical/index.js"></script>
<section>
  <div class="container .uix-spacing--s" style="padding-top:10px">
    <div class="row">
      <div class="col-12">
        <h4 class="uix-heading--pinline">{{$datas['name']}}</h4>
        <p class="uix-heading--pinline">{{$datas['brief']}}</p>
        <hr>
      </div>
    </div>
  </div>
</section>

@php
$pointMobileNum = $datas['mobileNum'];
$rowCount = $mobileClass ? $pointMobileNum : 8;
//$infos = $datas['infos'];
$symbols = [0 => '■■■■■　■■■■■', 1 => '■■■■■■■■■■■'];
$rand = time();
@endphp
<style>
.baguatu {
  position: relation;
  height:60px;
  letter-spacing:-5px;
  font-size:9px;
  line-height:11px;
  float:left;
  margin-top:10px;
  margin-bottom:10px;
  padding-right: 5px;
  @if ($mobileClass)
  margin-left:15%;
  margin-right:10%;
  @else
  margin-left:30%;
  margin-right:20%;
  @endif
  background-color:yellow;
  font-family: "宋体";
}
</style>

<div class="{{$mobileClass}}">
@php $serial = 1; @endphp
@foreach ($datas['chapterDatas'] as $pData)
<section class="uix-spacing--s" style="padding-top:0px; padding-bottom:25px">
  <div class="container" style="padding-left:2px;padding-right:3px;">
    <div class="row">
      <div class="col-12">
        <div class="uix-table uix-table--bordered">
          <div class="col-12" style="">
            <h4 class="uix-heading--pinline">{{$pData['bigData']['name']}}</h4>
            @if(isset($pData['bigData']['brief']))<p class="uix-heading--pinline">{{$pData['bigData']['brief']}}</p>@endif
          </div>
          <table>
            <tbody class="uix-t-l--md">
              @php $i = 1; @endphp
              @foreach ($pData['subInfos'] as $subData)
              @php $pCode = $subData['code']; $symbolDatas = explode(',', $subData['description']); @endphp
              @if ($i % $rowCount == 1)<tr>@endif
              <td style="vertical-align: middle;text-align:center;padding-left:2px;padding-right:1px;padding-bottom:3px; padding-top:5px;">
                <div class="baguatu" style="clear:both;align:center">
                <a href="/yijing-relate{{$pCode}}" style="color:#000000">
                @foreach ($symbolDatas as $symbol) {{$symbols[$symbol]}}<br>@endforeach
                </a>
                </div>
<br />
                @if (isset($subData['show_name']))
                <!--<div style="clear:both;text-align:center;font-size:@if ($mobileClass) 11pt @else 14pt @endif;">
                    {{$subData['show_name']}}
                </div>-->
                @endif
                <!--<div style="clear:both;text-align:center;font-size:@if ($mobileClass) 11pt @else 14pt @endif;">
                  <a href="/show-yijing-{{$pCode}}">
                    {{$serial}}-{{$subData['title']}}
                  </a>
                </div>-->
              </td>
              @if ($i % $rowCount == $rowCount)</tr>@endif
              @php $i += 1; $serial += 1; @endphp
              @endforeach
              @if ($i % $rowCount != $rowCount)</tr>@endif
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endforeach
</div>

<section class="uix-spacing--s" style="padding-top:0px; padding-bottom:25px">
  <div class="container" style="padding-left:5px;padding-right:3px;">
    <div class="row">
      <div class="col-12">
        <div class="uix-table uix-table--bordered">
          <div class="col-12" style="">
            <h4 class="uix-heading--pinline">易象</h4>
          </div>
          <table>
            <tbody class="uix-t-l--md">
              @foreach (['serial' => '序卦', 'zagua' => '杂卦', 'ejz' => '二进制', 'bagong' => '八宫'] as $code => $name)
              <td style="text-align:center;padding-left:3px;padding-right:1px;padding-bottom:3px; padding-top:5px;">
                <span style="margin: 0px;font-size:@if ($mobileClass) 9pt @else 14pt @endif;">
                  <a href="/yijing-{{$code}}">
                    {{$name}}
                  </a>
                </span>
              </td>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
