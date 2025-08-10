<template>
  <footer class="footer noto-sans-jp">
    <a href="#">会員登録</a>
    <a href="#">運営会社</a>
    <a href="#">利用規約</a>
    <a href="#">個人情報の取扱について</a>
    <a href="#">特定商取引法に基づく表記</a>
    <a href="#">お問い合わせ</a>

  </footer>
</template>
<style scoped>
.footer {
  display: flex;
  justify-content: center;
  gap: 40px;
  padding: 50px;
  height: 120px;
  background: #2E2E2E;
  color:
    #fff;
  position:
    fixed;
  bottom: 0;
  width: 100%;
  box-sizing: border-box;
}

.footer a {
  color: #fff;
  font-size: 11px;
  text-decoration: none;
}
</style>