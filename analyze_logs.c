#include <stdio.h>
#include <stdlib.h>
#include <string.h>

#define MAX_LINE 1024
#define MAX_PAGE 200

typedef struct {
    char page[256];
    int count;
} PageStat;

int main() {
    FILE *fp = fopen("access.log", "r");
    if (!fp) {
        printf("access.log file not found !\n");
        return 1;
    }

    PageStat stats[MAX_PAGE];
    int total_access = 0;
    int error_count = 0;
    int unique_pages = 0;

    char line[MAX_LINE];

    while (fgets(line, sizeof(line), fp)) {
        char ip[64], date[64], method[8], page[256], protocol[64];
        int status, size;

        if (sscanf(line, "%63s - - [%63[^]]] \"%7s %255s %63s\" %d %d",
                   ip, date, method, page, protocol, &status, &size) == 7) {
            total_access++;

            if (status >= 400) error_count++;

            int found = 0;
            for (int i = 0; i < unique_pages; i++) {
                if (strcmp(stats[i].page, page) == 0) {
                    stats[i].count++;
                    found = 1;
                    break;
                }
            }
            if (!found && unique_pages < MAX_PAGE) {
                strcpy(stats[unique_pages].page, page);
                stats[unique_pages].count = 1;
                unique_pages++;
            }
        }
    }

    fclose(fp);

    FILE *out = fopen("report.txt", "w");
    if (!out) {
        printf(" report.txt cannot be generated\n");
        return 1;
    }

    fprintf(out, "Assignment 8: Web Log Evaluation\n\n");
    fprintf(out, "Total Requests: %d\n", total_access);
    fprintf(out, "Total Errors : %d\n\n", error_count);

    fprintf(out, "Page Access Frequency:\n");
    fprintf(out, "---------------------------------------------\n");
    for (int i = 0; i < unique_pages; i++) {
        fprintf(out, "%-30s %5d\n", stats[i].page, stats[i].count);
    }

    fprintf(out, "\nReport generated successfully.\n");

    fclose(out);

    printf("✅ Log analyzing done. in report.txt .\n");
    return 0;
}
