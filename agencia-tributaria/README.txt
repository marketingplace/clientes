O COFRE TRIBUTÁRIO — LANDING PAGE
=================================

Arquivos principais
-------------------
- index.html        → página principal (hero + benefícios + formulário)
- assets/style.css  → estilos
- assets/main.js    → CSRF, UTM e validação básica
- submit.php        → recepção do formulário (CSV + e-mail)
- data/leads.csv    → banco de dados em CSV (criado no primeiro envio)
- thank-you.html    → página de obrigado
- privacidade.html  → política de privacidade
- .htaccess         → bloqueia acesso direto ao CSV (Apache)

Como publicar (cPanel/FTP)
--------------------------
1) Envie todo o conteúdo da pasta para public_html/ (ou pasta do site).
2) Garanta permissão de escrita na pasta /data (755 geralmente funciona).
3) Opcional: defina a variável de ambiente LEADS_TO no painel para o e-mail
   que receberá as notificações; senão, edite o 'submit.php' e troque o
   leads@seu-dominio.com.
4) Teste o formulário. Os leads ficarão em /data/leads.csv.
5) Para SMTP profissional, recomendo usar PHPMailer com credenciais em
   variáveis de ambiente — nunca salve senhas no código.

Observações importantes
-----------------------
- Esta página NÃO coleta senhas. Evite qualquer campo de credenciais.
- Campos UTM são capturados automaticamente (utm_source, utm_medium, utm_campaign).
- Existe honeypot e token simples contra spam/CSRF.
- Se o seu host não envia e-mails com 'mail()', use SMTP.
