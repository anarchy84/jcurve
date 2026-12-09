{{-- 브랜드 검색 분석 그림: 채널별 정보 대조표(채널 이름은 본문 「채널별로 무엇을 확인하는가」 표 그대로. 칸의 표시는 예시이고 실제 수치·고객 자료가 아니다) --}}
@php
    $jfBa = [
        ['전화번호 · 주소', ['기준', '일치', '다름', '일치', '없음']],
        ['영업시간', ['기준', '다름', '일치', '없음', '없음']],
        ['서비스 · 가격 설명', ['기준', '일치', '없음', '일치', '옛 정보']],
        ['연결 링크', ['기준', '일치', '일치', '끊김', '다른 출처']],
    ];
    $jfBaHot = ['다름', '끊김', '옛 정보', '다른 출처'];
@endphp
<section class="jf" aria-label="채널별 브랜드 정보 대조표">
    <div class="jf__in">
        <p class="jf__cap"><b>같은 브랜드, 채널마다 다른 정보</b> · 한 표에 놓고 맞춰 봅니다</p>
        <div class="jf-scroll">
            <table class="jf-sheet">
                <thead><tr><th>확인 항목</th><th>공식 홈페이지</th><th>네이버 검색·플레이스</th><th>구글 검색·지도</th><th>SNS·동영상</th><th>AI 답변</th></tr></thead>
                <tbody>
                    @foreach ($jfBa as $i => [$label, $cells])
                    <tr @class(['is-on' => $i === 1])>
                        <td>{{ $label }}</td>
                        @foreach ($cells as $cell)
                        <td><span @class(['jf-tag', 'jf-tag--b' => in_array($cell, $jfBaHot, true)])>{{ $cell }}</span></td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="jf__note">칸의 표시는 예시입니다. 실제 진단에서는 수집한 날짜와 조건을 함께 남깁니다.</p>
    </div>
</section>
