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

void enqueue(Node **head, Node **tail, int data)
{
	Node *newNode = createNode(data);
	if (*tail != NULL)
	{
		(*tail)->next = newNode;
	}
	else
	{
		*head = newNode;
	}
	*tail = newNode;
}

int dequeue(Node **head, Node **tail)
{
	if (*head == NULL)
	{
		return -1;
	}

	Node *temp = *head;
	int val = temp->data;
	*head = temp->next;
	if (*head == NULL)
	{
		*tail = NULL;
	}
	free(temp);
	return val;
}

void printQueue(Node *head)
{
	Node *temp = head;
	while (temp != NULL)
	{
		printf("%d -> ", temp->data);
		temp = temp->next;
	}
	printf("NULL\n");
}

int main()
{
	Node *head = NULL;
	Node *tail = NULL;

	enqueue(&head, &tail, 10);
	enqueue(&head, &tail, 20);
	enqueue(&head, &tail, 30);

	printf("Fila: ");
	printQueue(head);

	printf("Desenfileirado: %d\n", dequeue(&head, &tail));
	printf("Fila apos dequeue: ");
	printQueue(head);

	printf("Desenfileirado: %d\n", dequeue(&head, &tail));
	printf("Fila apos dequeue: ");
	printQueue(head);

	return 0;
}
