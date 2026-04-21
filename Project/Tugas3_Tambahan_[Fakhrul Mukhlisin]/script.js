function appendCharacter(character) {
    var result = document.getElementById('result');
    result.value += character;
}

function clearResult() {
    var result = document.getElementById('result');
    result.value = '';
}

function deleteLastCharacter() {
    var result = document.getElementById('result');
    result.value = result.value.slice(0, -1);
}

function evaluateExpression() {
    var result = document.getElementById('result');
    var expression = result.value;

    try {
        var evalResult = eval(expression);
        result.value = evalResult;
    } catch (error) {
        result.value = 'Error';
    }
}

function deleteResult() {
    var result = document.getElementById('result');
    result.value = '';
}
