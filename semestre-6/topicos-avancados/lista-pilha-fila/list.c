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

void insert(Node **head, int data)
{
	Node *newNode = createNode(data);
	newNode->next = *head;
	*head = newNode;
}

void removeNode(Node **head, int data)
{
	Node *temp = *head;
	Node *prev = NULL;

	if (temp != NULL && temp->data == data)
	{
		*head = temp->next;
		free(temp);
		return;
	}

	while (temp != NULL && temp->data != data)
	{
		prev = temp;
		temp = temp->next;
	}

	if (temp == NULL)
	{
		return;
	}

	prev->next = temp->next;
	free(temp);
}

void printList(Node *head)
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

	insert(&head, 10);
	insert(&head, 20);
	insert(&head, 30);

	printf("Lista: ");
	printList(head);

	removeNode(&head, 20);
	printf("Apos remover 20: ");
	printList(head);

	removeNode(&head, 30);
	printf("Apos remover 30: ");
	printList(head);

	return 0;
}
