#include <stdio.h>
#include <stdlib.h>

typedef struct Node 
{
	int data;
	struct Node *next;
	struct Node *prev;
} Node;

Node* createNode(int data)
{
	Node *new = malloc(sizeof(Node));
	new->data = data;
	new->next = NULL;
	new->prev = NULL;
	return new;
}

int main()
{
	Node *start = createNode(10);

	start->next = createNode(20);
	start->next->prev = start;

	start->next->next = createNode(30);
	start->next->next->prev = start->next;

	start->next->next->next = createNode(40);
	start->next->next->next->prev = start->next->next;

	printf("Ordem direta:");

	Node *current = start;
	while(current != NULL)
	{
		printf(" %d", current->data);
	
		if (current->next == NULL)
		{
			break;
		}

		current = current->next;
	}

	printf("\nOrdem reversa:");

	do
	{
		printf(" %d", current->data);
		current = current->prev;
	} while(current != NULL);
	printf("\n");

	current = start;
	while (current != NULL)
	{
		Node *temp = current->next;
		free(current);
		current = temp;
	}
	start = NULL;

	return 0;
}
