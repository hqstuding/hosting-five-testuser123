import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.0/firebase-app.js";
import { getFirestore, doc, onSnapshot, setDoc, serverTimestamp } from "https://www.gstatic.com/firebasejs/11.6.0/firebase-firestore.js";
import { firebaseConfig } from "./firebase-config.js";

const TEST_CODE = "TestUser123";
const statusEl = document.getElementById("firebase-status");
const savedEl = document.getElementById("saved-code");
const savedAtEl = document.getElementById("saved-at");
const saveButton = document.getElementById("save-test");
const year = document.getElementById("year");
if (year) year.textContent = new Date().getFullYear();

const isConfigured = firebaseConfig.apiKey && !firebaseConfig.apiKey.startsWith("YOUR_") &&
  firebaseConfig.projectId && !firebaseConfig.projectId.startsWith("YOUR_") &&
  firebaseConfig.appId && !firebaseConfig.appId.startsWith("YOUR_");

if (!isConfigured) {
  statusEl.textContent = "يلزم إدخال إعدادات تطبيق Firebase في firebase-config.js ثم إعادة النشر.";
  statusEl.classList.add("status-warning");
} else {
  try {
    const app = initializeApp(firebaseConfig);
    const db = getFirestore(app);
    const testRef = doc(db, "testEntries", TEST_CODE);
    saveButton.disabled = false;
    statusEl.textContent = "متصل بـ Firebase؛ اضغط الحفظ لإنشاء سجل الاختبار.";
    statusEl.classList.add("status-ready");

    onSnapshot(testRef, (snapshot) => {
      if (snapshot.exists()) {
        const data = snapshot.data();
        savedEl.textContent = data.code || TEST_CODE;
        const date = data.createdAt?.toDate?.();
        savedAtEl.textContent = date ? `تم الحفظ ${date.toLocaleString("ar")}` : "السجل محفوظ في Firestore";
        statusEl.textContent = "تم تحميل القيمة من Firestore؛ جرّب تحديث الصفحة للتحقق.";
      } else {
        savedEl.textContent = "لا يوجد سجل بعد";
        savedAtEl.textContent = "اضغط زر الحفظ";
      }
    }, (error) => {
      statusEl.textContent = `تعذر قراءة Firestore: ${error.message}`;
      statusEl.classList.add("status-warning");
    });

    saveButton.addEventListener("click", async () => {
      saveButton.disabled = true;
      saveButton.textContent = "جارٍ الحفظ…";
      try {
        await setDoc(testRef, { code: TEST_CODE, createdAt: serverTimestamp() }, { merge: true });
        statusEl.textContent = "نجح الحفظ؛ حدّث الصفحة وتأكد من بقاء السجل.";
        statusEl.classList.add("status-ready");
      } catch (error) {
        statusEl.textContent = `تعذر الحفظ: ${error.message}. راجع إعدادات Firestore وقواعده.`;
        statusEl.classList.add("status-warning");
      } finally {
        saveButton.disabled = false;
        saveButton.textContent = "حفظ في Firebase";
      }
    });
  } catch (error) {
    statusEl.textContent = `فشل إعداد Firebase: ${error.message}`;
    statusEl.classList.add("status-warning");
  }
}
