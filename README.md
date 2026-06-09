# 💻 PHP MySQL Web Forum Projesi

Bu proje, yerel geliştirme ortamından canlı Linux sunucusuna taşınabilir şekilde tasarlanmış, PHP, Bootstrap 5 ve MySQL kullanılarak geliştirilmiş dinamik bir web forum uygulamasıdır. 

---

## 📺 Proje Tanıtım Videosu

Projenin tüm fonksiyonlarını, canlı sunumunu ve teknik detaylarını içeren 2 dakikalık video sunumuna aşağıdaki bağlantıdan ulaşabilirsiniz:

[Proje Sunum Videosu (YouTube)](https://youtu.be/VakBciTU-LI)

---

## 🌟 Ekran Görüntüleri

![1. Ana Sayfa Görünümü](ana_sayfa.png)

![2. Giriş Ekranı](giris_ekrani.png)

![3. Kayıt Ekranı](kayit_ekrani.png)

![4. Başlık Görüntüleme](baslik_goruntuleme.png)

![5. Konu Açma](baslik_olusturma.png)

---

## 📊 Veritabanı Mimarisi

Veritabanı toplam **8 tablodan** oluşmaktadır. Çekirdek CRUD döngüsü 6 aktif tablo üzerinden yürütülürken, 2 tablo sistemin gelecekteki büyüme potansiyeli için ölçeklenebilir (scalable) mimari olarak eklenmiştir:

* **USER & ROLE:** Yetkilendirme ve üyelik altyapısı.
* **CATEGORY, THREAD & POST:** Forumun içerik ve hiyerarşi döngüsü.
* **INTERACTION & PREFERENCE:** Beğeni logları ve kullanıcı ilgi skoruna göre özelleştirilmiş içerik önerme algoritmasının altyapısı.

---

## 🛠 Kullanılan Teknolojiler

* PHP 8.x (PDO Veritabanı Sürücüsü)
* Bootstrap 5
* MySQL