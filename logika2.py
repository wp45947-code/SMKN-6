command = input("Enter command: ")

if command == "greet":
    name = input("Your name: ")
    print("bisakah kamu pergi ke mesa kaum dia akan kami minta", name)

elif command == "find sum of numbers":
    numbers = input("The numbers separated by space: ")
    total = 0
    for str in numbers.split(' '):
        total = total + int(str)
    print("total:", total)

elif command == "lucky number":
    import random
    n = random.randint(0, 15)
    print("your lucky number:", n)

else:
    print("unrecognized command")