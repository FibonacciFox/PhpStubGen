using System.Reflection;
using System.Runtime.Loader;

namespace PhpStubGen;

class Program
{
    static int Main(string[] args)
    {
        try
        {
            // Обязательный аргумент:
            //   --project <path>   : каталог проекта или путь к .csproj
            // Необязательные:
            //   --with-bases       : генерировать всю иерархию баз/интерфейсов (без generic)
            //   <outDir>           : каталог вывода (по умолчанию ./out)

            var argList = args.ToList();
            string? projectArg = ReadOption(argList, "--project");
            bool withBases = argList.Remove("--with-bases");

            if (string.IsNullOrWhiteSpace(projectArg))
            {
                Console.Error.WriteLine("Укажите проект: --project <path-to-csproj-or-folder>");
                return 2;
            }

            string outDir = argList.FirstOrDefault(a => !a.StartsWith("--", StringComparison.Ordinal))
                            ?? Path.Combine(Environment.CurrentDirectory, "out");
            Directory.CreateDirectory(outDir);

            var projectDir = ResolveProjectDirectory(projectArg);
            Console.WriteLine($"Project: {projectDir}");

            // 1) Пакеты проекта
            var pkgs = PackageDiscovery.ListPackages(projectDir);
            if (pkgs.Count == 0)
            {
                Console.WriteLine("Пакеты не найдены (dotnet list package вернул пусто).");
                return 0;
            }

            // 2) NuGet cache + список подходящих папок (lib|ref/<tfm>) для каждого пакета
            var nugetRoot = NugetResolver.GetNugetRoot();
            Console.WriteLine($"NuGet root: {nugetRoot}");

            var tfmPreference = NugetResolver.BuildTfmPreference(null); // авто-приоритет
            var apiDirs = new HashSet<string>(StringComparer.OrdinalIgnoreCase);
            foreach (var p in pkgs)
            {
                foreach (var dir in NugetResolver.FindBestApiDirs(nugetRoot, p.Id, p.Version, tfmPreference))
                    apiDirs.Add(dir);
            }

            if (apiDirs.Count == 0)
            {
                Console.WriteLine("Не нашли ни одной подходящей lib/ref-директории в NuGet-кэше.");
                return 0;
            }

            // 3) Резолвер зависимостей — ищем .dll в найденных папках
            RegisterAssemblyResolver(apiDirs);

            // 4) Загружаем сборки и их XML-комментарии
            var assemblyPaths = apiDirs
                .SelectMany(d => Directory.EnumerateFiles(d, "*.dll", SearchOption.TopDirectoryOnly))
                .Where(IsManagedAssemblyPath)
                .Distinct(StringComparer.OrdinalIgnoreCase)
                .ToList();

            var docs = new XmlDocProvider();
            foreach (var asmPath in assemblyPaths)
                docs.TryAddFromAssemblyPath(asmPath);

            // 5) Генерация
            foreach (var asmPath in assemblyPaths)
            {
                try
                {
                    var asm = AssemblyLoadContext.Default.LoadFromAssemblyPath(asmPath);
                    PhpStubGenerator.GenerateAssembly(asm, outDir, recurseExternal: withBases, docs);
                }
                catch (Exception ex)
                {
                    Console.Error.WriteLine($"Skip assembly '{asmPath}': {ex.Message}");
                }
            }

            PhpStubGenerator.WritePeachpieEventHelpers(outDir);
            Console.WriteLine("OK");
            return 0;
        }
        catch (Exception ex)
        {
            Console.Error.WriteLine("Ошибка:");
            Console.Error.WriteLine(ex);
            return 1;
        }
    }

    static string? ReadOption(List<string> args, string name)
    {
        var i = args.IndexOf(name);
        if (i >= 0 && i + 1 < args.Count && !args[i + 1].StartsWith("--", StringComparison.Ordinal))
        {
            var v = args[i + 1];
            args.RemoveAt(i + 1);
            args.RemoveAt(i);
            return v;
        }
        return null;
    }

    static string ResolveProjectDirectory(string path)
    {
        if (File.Exists(path) && Path.GetExtension(path).Equals(".csproj", StringComparison.OrdinalIgnoreCase))
            return Path.GetDirectoryName(Path.GetFullPath(path))!;
        if (Directory.Exists(path))
            return Path.GetFullPath(path);
        throw new DirectoryNotFoundException($"Project path not found: {path}");
    }

    static void RegisterAssemblyResolver(IEnumerable<string> searchDirs)
    {
        var dirs = searchDirs.Distinct(StringComparer.OrdinalIgnoreCase).ToArray();
        AssemblyLoadContext.Default.Resolving += (ctx, name) =>
        {
            try
            {
                var file = name.Name + ".dll";
                foreach (var d in dirs)
                {
                    var candidate = Path.Combine(d, file);
                    if (File.Exists(candidate))
                        return ctx.LoadFromAssemblyPath(candidate);
                }
            }
            catch { }
            return null;
        };
    }

    static bool IsManagedAssemblyPath(string path)
    {
        try { AssemblyName.GetAssemblyName(path); return true; }
        catch { return false; }
    }
}