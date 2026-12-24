// تعريف ثابت يمثل اسم المفتاح الذي سنخزن تحته البيانات في localStorage
const STORAGE_KEY = "student_tasks";

function getTasks() {
    const data = localStorage.getItem(STORAGE_KEY);
    // إذا كانت هناك بيانات محفوظة حولها من نص JSON إلى مصفوفة، وإلا أرجع مصفوفة فارغة []
    if (data !== null) {
        return JSON.parse(data);
    } else {
        return [];
    }
}

function renderTasks() {
    const tasks = getTasks();
    const list = document.getElementById("taskList");
    list.innerHTML = "";
    for (let i = 0; i < tasks.length; i++) {
        const task = tasks[i];
        const li = document.createElement("li");
        li.innerHTML = `
            <span>${task}</span>
            <button class="danger" onclick="deleteTask(${i})">حذف</button>
        `;
        list.appendChild(li);
    }
}

// إضافة مهمة وحفظها في localStorage
function addTask() {
    const input = document.getElementById("taskInput");
    const text = input.value.trim();
    if (!text) return;
    const tasks = getTasks();
    tasks.push(text);
    localStorage.setItem(STORAGE_KEY, JSON.stringify(tasks));
    input.value = "";
    renderTasks();
}

// حذف مهمة واحدة
function deleteTask(index) {
    const tasks = getTasks();
    tasks.splice(index, 1); // حذف عنصر واحد من الموقع index
    localStorage.setItem(STORAGE_KEY, JSON.stringify(tasks)); // حفظ المصفوفة الجديدة
    renderTasks();
}

// مسح جميع البيانات من localStorage
function clearAllTasks() {
    localStorage.removeItem(STORAGE_KEY);
    renderTasks();
}

// استرجاع البيانات بمجرد الدخول إلى الصفحة
renderTasks();
