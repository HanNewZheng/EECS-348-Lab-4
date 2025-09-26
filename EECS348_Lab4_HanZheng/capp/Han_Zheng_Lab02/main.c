#include <stdio.h>
#include "isOdd.h"
int main(void) {
    int n;
    if (scanf("%d", &n) != 1) {   
        return 1;
    }
    if (isOdd(n)) {
        printf("odd\n");
    } else {
        printf("even\n");
    }
    return 0;
}
