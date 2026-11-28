import pymysql

conn = pymysql.connect(host='127.0.0.1', user='root', db='AprendaJaDB')
print('DB charset:', conn.character_set_database)
print('DB collation:', conn.collation_database)

# Check table charsets
cursor = conn.cursor()
cursor.execute("SHOW TABLES")
tables = cursor.fetchall()
for table in tables:
    table_name = table[0]
    cursor.execute(f"SHOW CREATE TABLE {table_name}")
    create = cursor.fetchone()
    print(f"\nTable: {table_name}")
    print(f"  Charset: {create[1]}")
    print(f"  Collation: {create[2]}")

conn.close()