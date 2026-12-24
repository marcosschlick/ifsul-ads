#include <stdio.h>
#include <stdlib.h>

typedef struct Node
{
	int data;
	struct Node *next;
} Node;

Node *createNode(int data)
{
	Node *newNode = (Node *)malloc(sizeof(Node));
	newNode->data = data;
	newNode->next = NULL;
	return newNode;
}

void push(Node **top, int data)
{
	Node *newNode = createNode(data);
	newNode->next = *top;
	*top = newNode;
}

int pop(Node **top)
{
	if (*top == NULL)
	{
		return -1;
	}

	Node *temp = *top;
	int val = temp->data;
	*top = temp->next;
	free(temp);
	return val;
}

void printStack(Node *top)
{
	Node *temp = top;
	while (temp != NULL)
	{
		printf("%d -> ", temp->data);
		temp = temp->next;
	}
	printf("NULL\n");
}

int main()
{
	Node *top = NULL;

	push(&top, 10);
	push(&top, 20);
	push(&top, 30);

	printf("Pilha: ");
	printStack(top);

	printf("Desempilhado: %d\n", pop(&top));
	printf("Pilha apos pop: ");
	printStack(top);

	printf("Desempilhado: %d\n", pop(&top));
	printf("Pilha apos pop: ");
	printStack(top);

	return 0;
}
