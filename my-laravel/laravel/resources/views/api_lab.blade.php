<!doctype html>
<html lang="ko">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>내 메모 API 실험실</title>
<style>body{font:16px/1.7 system-ui;max-width:850px;margin:35px auto;padding:20px;background:#101b2d;color:#ecf3ff}button,input,textarea{font:inherit;padding:9px;border-radius:6px}button{cursor:pointer;background:#a9efdb;color:#102f29;border:0;margin:6px}label{display:block;margin:12px 0}input,textarea{display:block;width:95%}pre{white-space:pre-wrap;overflow-wrap:anywhere;padding:20px;background:#071020}a{color:#a1ceff}</style></head>
<body><a href="/memos">메모 목록</a><h1>내 메모 API 실험실</h1>
<p>요청을 보낸 뒤 상태 코드와 JSON을 확인하세요. 외부 서비스는 호출하지 않습니다.</p>
<label>검색어 <input id="query" placeholder="비우면 전체 목록"></label>
<button type="button" id="list">GET 목록</button>
<label>메모 ID <input id="memo-id" type="number" min="1" value="1"></label>
<button type="button" id="show">GET 한 건</button>
<label>삭제할 메모 ID <input id="delete-memo-id" type="number" min="1" value="1"></label>
<button type="button" id="delete">DELETE 삭제</button>
<label>제목 <input id="title" value="API로 만든 메모"></label>
<label>내용 <textarea id="content">POST 요청으로 저장했습니다.</textarea></label>
<button type="button" id="store">POST 저장</button>
<p id="status" role="status">아직 요청하지 않았습니다.</p><pre id="result"></pre>
<script>
const statusBox = document.getElementById('status');
const resultBox = document.getElementById('result');
async function send(path, method = 'GET', body = null) {
    const buttons = [...document.querySelectorAll('button')];
    buttons.forEach(button => button.disabled = true);
    statusBox.textContent = `${method} ${path} 요청 중…`;
    resultBox.textContent = '';
    try {
        const response = await fetch(path, {
            method,
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
            ...(body ? { body: JSON.stringify(body) } : {}),
        });
        statusBox.textContent = `${method} ${path} → HTTP ${response.status}`;
        if (response.status === 204) {
            resultBox.textContent = '(204 No Content)';
            return;
        }
        const data = await response.json();
        resultBox.textContent = JSON.stringify(data, null, 2);
    } catch (error) {
        statusBox.textContent = '통신 또는 JSON 응답 확인 실패: ' + error.message;
    } finally {
        buttons.forEach(button => button.disabled = false);
    }
}
document.getElementById('list').onclick = () => send('/api/memos?q=' + encodeURIComponent(document.getElementById('query').value));
document.getElementById('show').onclick = () => send('/api/memos/' + encodeURIComponent(document.getElementById('memo-id').value));
document.getElementById('delete').onclick = () => send('/api/memos/' + encodeURIComponent(document.getElementById('delete-memo-id').value), 'DELETE');
document.getElementById('store').onclick = () => send('/api/memos', 'POST', {
    title: document.getElementById('title').value,
    content: document.getElementById('content').value,
});
</script></body></html>
