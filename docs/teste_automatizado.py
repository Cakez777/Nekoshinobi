import re, html, urllib.request, urllib.parse, http.cookiejar
B = "http://127.0.0.1:8080/"
cj = http.cookiejar.CookieJar()
op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))
def get(p):
    return op.open(B+p).read().decode()
def token(p):
    return re.search(r'name="csrf" value="([0-9a-f]+)"', get(p)).group(1)
def post(p, data, form=None):
    data = dict(data); data["csrf"] = token(form or p)
    r = op.open(B+p, urllib.parse.urlencode(data).encode())
    return r.read().decode()
def msgs(h):
    out = [html.unescape(re.sub(r"<[^>]+>", " ", m)) for m in re.findall(r'<div class="aviso[^>]*>(.*?)</div>', h, re.S)]
    return [" ".join(x.split()) for x in out]
def nomes(h):
    return re.findall(r"<td>([^<]+)</td>\s*<td>[^<]+@[^<]+</td>", h)

print("T1 cadastro gato valido:", msgs(post("gatos/cadastrar.php", dict(nome="Ninja Teste", email="teste1@nekoshinobi.edu", vidas_restantes="9", status="ativo", curso_id="1", data_matricula="2026-11-20"))))
print("T2 cadastro curso valido:", msgs(post("cursos/cadastrar.php", dict(nome="Miados Estratégicos", descricao="Comunicação sonora para convencer humanos a abrir a lata.", mestre="Mestra Pata-de-Veludo", nivel_perigo="2", vagas="1"))))
print("T3 editar Mochi branca->amarela:", msgs(post("gatos/editar.php?id=1", dict(nome="Mochi", email="mochi@nekoshinobi.edu", vidas_restantes="9", status="ativo", curso_id="1", data_matricula="2026-02-10", faixa="amarela"), "gatos/editar.php?id=1")))
print("T4 excluir gato 15:", msgs(post("gatos/excluir.php", dict(id="15"), "gatos/excluir.php?id=15")))
h = get("gatos/listar.php?busca=mo&ordem=nome_desc"); print("T5a busca 'mo' Z-A:", nomes(h), re.search(r'(\d+) gato\(s\) encontrado\(s\). Página (\d+) de (\d+)', h).group(0))
h = get("gatos/listar.php?ordem=recentes&pagina=2"); print("T5b pagina 2 recentes:", nomes(h), re.search(r'Página \d+ de \d+', h).group(0))
print("   links preservam ordem:", re.findall(r'href="(\?[^"]*pagina=1[^"]*)"', h)[:1])
h = post("gatos/cadastrar.php", dict(nome="", email="nao-e-email", vidas_restantes="12", status="ativo", curso_id="1", data_matricula="2099-01-01")); print("T6 invalidos:", msgs(h))
print("   total de gatos no banco inalterado ->", re.search(r'(\d+) gato', get("gatos/listar.php")).group(0))
print("R1 excluir curso 1 com gatos:", msgs(post("cursos/excluir.php", dict(id="1"), "cursos/excluir.php?id=1")))
print("R2 curso lotado (vagas=1, 2o gato):", end=" ")
cid = re.search(r'curso_id.*?value="(\d+)"[^>]*>\s*Miados', get("gatos/cadastrar.php"), re.S).group(1)
print(msgs(post("gatos/cadastrar.php", dict(nome="Gato Um", email="g1@x.com", vidas_restantes="9", status="ativo", curso_id=cid, data_matricula="2026-11-20"))), end=" | ")
print(msgs(post("gatos/cadastrar.php", dict(nome="Gato Dois", email="g2@x.com", vidas_restantes="9", status="ativo", curso_id=cid, data_matricula="2026-11-20"))))
print("R4 pular faixa (Luna id6 branca->verde):", msgs(post("gatos/editar.php?id=6", dict(nome="Luna", email="luna@nekoshinobi.edu", vidas_restantes="8", status="ativo", curso_id="2", data_matricula="2026-03-15", faixa="verde"), "gatos/editar.php?id=6")))
print("R5 faixa branca em curso perigo 4:", msgs(post("gatos/cadastrar.php", dict(nome="Gato Ousado", email="ousado@x.com", vidas_restantes="9", status="ativo", curso_id="4", data_matricula="2026-11-20"))))
print("CSRF ausente:", end=" ")
try:
    r = op.open(B+"gatos/excluir.php", urllib.parse.urlencode({"id":"1"}).encode()); print(msgs(r.read().decode()))
except Exception as ex: print(ex)
print("XSS escapado:", end=" ")
post("cursos/cadastrar.php", dict(nome="<script>alert(1)</script>", descricao="x", mestre="y", nivel_perigo="1", vagas="1"))
h = get("cursos/listar.php?busca=script"); print("&lt;script&gt;" in h, "<script>alert" in h)

h = get("dashboard.php")
kp = re.findall(r'kpi-num">([^<]+)</span><span class="kpi-rotulo">([^<]+)', h)
print("Dashboard indicadores:", [(html.unescape(a), html.unescape(b)) for a, b in kp])
