### Senanu Yao Folikumah, 22490587
### [Public repo link](https://github.com/self-reliantkid/dcit201-assignment2-php-22490587)

---

## How to Run

### Project
For HTTPS:
``git clone https://github.com/self-reliantkid/dcit201-assignment2-php-22490587.git``

For SSH: ``git clone git@github.com:self-reliantkid/dcit201-assignment2-php-22490587.git``

and then,
``cd dcit201-assignment2-php-22490587``

### Question 1
```
cd q1-encapsulation
php index.php
```

### Question 2
```

```

### Question 3
```

```

### Question 4
```

```

---

## Output of Questions

### Question 1
```
Score added: true
Score added: true

Score added (above 100): false
Score added (duplicate course): false
Score added (badly formatted course): false

Average: 91.5
Grade: A
Grade: A
Grade: N/A

Name error: Name is empty
Access scores from outside: Cannot access private property StudentRecord::$scores
Change studentId: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2
```

```

### Question 3
```

```

### Question 4
```

```

---

## Answers to _"In Your README"_
### Question 1
`private` is an access modifier that ensures that a field is only accessible within its class while `readonly` ensures that a field cannot be modified after initialization.

`$studentId` is public and readonly because it needs to be visible but can only be set once.

`$scores` is private because it doesn't need to be visible and should only change through `addScore()`.

### Question 2

### Question 3

### Question 4

---

## Usage of AI tools
### AI Overview (from Google Search)
- To figure out constructor property promotion.
- Understand the uses of `preg_match`.

### Claude
- To get sample drills to practice basic PHP concepts.
- To review code and spot bugs.
- To explain new PHP concepts.