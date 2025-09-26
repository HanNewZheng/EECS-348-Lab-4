CC=gcc
CFLAGS=-Wall -Wextra -std=c11 -O2
TARGET=oddcheck
OBJS=main.o isOdd.o
all: $(TARGET)
$(TARGET): $(OBJS)
	$(CC) $(OBJS) -o $(TARGET)
%.o: %.c
	$(CC) $(CFLAGS) -c $< -o $@
.PHONY: clean
clean:
	rm -f $(TARGET) *.o
