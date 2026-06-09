function validateLogin() {
    var username = document.getElementById('username').value.trim();
    var password = document.getElementById('password').value.trim();

    if (username === '') {
        alert('Please enter your username.');
        return false;
    }

    if (password === '') {
        alert('Please enter your password.');
        return false;
    }

    if (password.length < 6) {
        alert('Password must be at least 6 characters.');
        return false;
    }

    return true;
}


function validateForm() {
    var name   = document.getElementById('name').value.trim();
    var course = document.getElementById('course').value.trim();
    var marks  = document.getElementById('marks').value.trim();

    if (name === '') {
        alert('Please enter the student name.');
        return false;
    }

    if (course === '') {
        alert('Please enter the course name.');
        return false;
    }

    if (marks === '') {
        alert('Please enter the marks.');
        return false;
    }

    if (isNaN(marks) || marks < 0 || marks > 100) {
        alert('Marks must be a number between 0 and 100.');
        return false;
    }

    return true;
}